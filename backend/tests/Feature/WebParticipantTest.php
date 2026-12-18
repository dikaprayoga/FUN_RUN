<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebParticipantTest extends TestCase
{
    use RefreshDatabase;

    protected User $participant;
    protected User $admin;
    protected Event $event;
    protected Category $category5k;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->admin = User::where('email', 'admin@funrun.test')->first();
        $this->participant = User::where('email', 'runner@funrun.test')->first();
        $this->event = Event::first();
        $this->category5k = Category::where('bib_prefix', '5K')->first();
    }

    public function test_landing_page_loads_with_event_and_categories(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('SMAKZIE');
        $response->assertSee('FUN RUN 2026');
        $response->assertSee($this->category5k->name);
    }

    public function test_participant_login_flow(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');

        $loginResponse = $this->post('/login', [
            'email' => 'runner@funrun.test',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('participant.tickets'));
        $this->assertAuthenticatedAs($this->participant);
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $loginResponse = $this->post('/login', [
            'email' => 'admin@funrun.test',
            'password' => 'password',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_participant_can_view_registration_form(): void
    {
        $response = $this->actingAs($this->participant)->get('/register-run');
        $response->assertStatus(200);
        $response->assertSee('Formulir Pendaftaran Peserta');
    }

    public function test_participant_can_submit_checkout(): void
    {
        $payload = [
            'participants' => [
                [
                    'category_id' => $this->category5k->id,
                    'runner_name' => 'Peserta Web Test',
                    'runner_id_card' => '3201123456780009',
                    'runner_email' => 'webtest@runner.com',
                    'runner_phone' => '081299998888',
                    'emergency_contact_name' => 'Keluarga Runner',
                    'emergency_contact_phone' => '081277776666',
                    'blood_type' => 'O',
                    'jersey_size' => 'L',
                ],
            ],
            'notes' => 'Catatan pendaftaran dari web test',
        ];

        $response = $this->actingAs($this->participant)->post('/register-run', $payload);

        $order = Order::where('user_id', $this->participant->id)->latest('id')->first();
        $this->assertNotNull($order);
        $response->assertRedirect(route('payment.mock', $order->order_number));

        // Simulate payment success
        $simResponse = $this->postJson("/api/payment/simulate-success/{$order->order_number}");
        $simResponse->assertStatus(200);

        // Verify ticket BIB was generated
        $ticket = Ticket::where('order_id', $order->id)->first();
        $this->assertNotNull($ticket);
        $this->assertNotNull($ticket->bib_number);
        $this->assertStringStartsWith('5K-', $ticket->bib_number);
    }

    public function test_participant_can_view_my_tickets_and_download_pdf(): void
    {
        $response = $this->actingAs($this->participant)->get('/my-tickets');
        $response->assertStatus(200);
        $response->assertSee('Tiket Lari Saya');

        $ticket = Ticket::whereHas('order', function ($q) {
            $q->where('user_id', $this->participant->id)->where('payment_status', 'paid');
        })->first();

        $this->assertNotNull($ticket);

        $detailResponse = $this->actingAs($this->participant)->get("/my-tickets/{$ticket->id}");
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee($ticket->runner_name);

        $pdfResponse = $this->actingAs($this->participant)->get("/tickets/{$ticket->id}/download-pdf");
        $pdfResponse->assertStatus(200);
        $this->assertEquals('application/pdf', $pdfResponse->headers->get('content-type'));
    }

    public function test_user_can_register_with_any_email_via_api(): void
    {
        $payload = [
            'name' => 'Budi Bebas',
            'email' => 'budibebas@gmail.com',
            'phone' => '081234567890',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->postJson('/api/register', $payload);
        $response->assertStatus(201);
        $response->assertJsonPath('success', true);
        $this->assertDatabaseHas('users', ['email' => 'budibebas@gmail.com']);
    }

    public function test_user_can_register_with_any_email_via_web(): void
    {
        $payload = [
            'name' => 'Siti Bebas',
            'email' => 'sitibebas@gmail.com',
            'phone' => '081987654321',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ];

        $response = $this->post('/register', $payload);
        $response->assertRedirect(route('participant.register_run'));
        $this->assertDatabaseHas('users', ['email' => 'sitibebas@gmail.com']);
    }

    public function test_midtrans_service_creates_real_snap_transaction(): void
    {
        $order = Order::where('user_id', $this->participant->id)->first();
        $this->assertNotNull($order);

        $service = app(\App\Services\MidtransService::class);
        $testOrder = clone $order;
        $testOrder->order_number = 'TEST-SNAP-' . time() . '-' . rand(100, 999);

        $snapData = $service->createSnapTransaction($testOrder);

        $this->assertArrayHasKey('token', $snapData);
        $this->assertArrayHasKey('redirect_url', $snapData);
        $this->assertNotEmpty($snapData['token']);
        $this->assertNotEmpty($snapData['redirect_url']);
        $this->assertFalse($snapData['is_mock']);
        $this->assertStringContainsString('sandbox.midtrans.com', $snapData['redirect_url']);
    }

    public function test_midtrans_webhook_handles_get_and_post(): void
    {
        // GET health check
        $getResponse = $this->getJson('/api/payment/webhook');
        $getResponse->assertStatus(200);
        $getResponse->assertJsonPath('status', 'active');

        // POST empty ping
        $postPingResponse = $this->postJson('/api/payment/webhook', []);
        $postPingResponse->assertStatus(200);
        $postPingResponse->assertJsonPath('status', 'success');
    }
}
