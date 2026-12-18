import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import 'package:provider/provider.dart';
import '../../models/category_model.dart';
import '../../providers/registration_provider.dart';
import '../../widgets/jersey_3d_viewer.dart';
import '../../widgets/jersey_size_dialog.dart';
import '../checkout/payment_screen.dart';

class RegistrationFormScreen extends StatefulWidget {
  final List<CategoryModel> availableCategories;

  const RegistrationFormScreen({
    super.key,
    required this.availableCategories,
  });

  @override
  State<RegistrationFormScreen> createState() => _RegistrationFormScreenState();
}

class _RegistrationFormScreenState extends State<RegistrationFormScreen> {
  final NumberFormat _currencyFormat =
      NumberFormat.currency(locale: 'id_ID', symbol: 'Rp ', decimalDigits: 0);

  final List<String> _jerseySizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'];
  final List<String> _bloodTypes = ['A', 'B', 'AB', 'O'];

  @override
  Widget build(BuildContext context) {
    final regProv = Provider.of<RegistrationProvider>(context);

    return Scaffold(
      backgroundColor: const Color(0xFFF8FAFC),
      appBar: AppBar(
        title: const Text(
          'Formulir Pendaftaran Pelari',
          style: TextStyle(fontWeight: FontWeight.bold, fontSize: 16),
        ),
        backgroundColor: Colors.white,
        foregroundColor: const Color(0xFF0F172A),
        elevation: 0,
      ),
      body: SafeArea(
        child: SingleChildScrollView(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              // Notice banner
              Container(
                padding: const EdgeInsets.all(12),
                decoration: BoxDecoration(
                  color: const Color(0xFFF0F9FF),
                  borderRadius: BorderRadius.circular(12),
                  border: Border.all(color: const Color(0xFFBAE6FD)),
                ),
                child: const Row(
                  children: [
                    Icon(Icons.info_outline, color: Color(0xFF0284C7), size: 18),
                    SizedBox(width: 8),
                    Expanded(
                      child: Text(
                        'Data ini akan dicetak pada E-Tiket & BIB Number resmi. Pastikan NIK dan nama sesuai KTP.',
                        style: TextStyle(fontSize: 11, color: Color(0xFF0369A1)),
                      ),
                    ),
                  ],
                ),
              ),
              const SizedBox(height: 16),

              // Participant Cards List
              ...regProv.participants.asMap().entries.map((entry) {
                final index = entry.key;
                final participant = entry.value;

                return Container(
                  margin: const EdgeInsets.only(bottom: 16),
                  padding: const EdgeInsets.all(16),
                  decoration: BoxDecoration(
                    color: Colors.white,
                    borderRadius: BorderRadius.circular(20),
                    border: Border.all(color: const Color(0xFFE2E8F0)),
                    boxShadow: [
                      BoxShadow(
                        color: Colors.black.withOpacity(0.02),
                        blurRadius: 10,
                        offset: const Offset(0, 4),
                      ),
                    ],
                  ),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      // Header Row (Peserta #X, Category Badge, Remove Button)
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          Row(
                            children: [
                              Container(
                                width: 28,
                                height: 28,
                                decoration: BoxDecoration(
                                  color: const Color(0xFF0284C7),
                                  borderRadius: BorderRadius.circular(8),
                                ),
                                child: Center(
                                  child: Text(
                                    '${index + 1}',
                                    style: const TextStyle(
                                      color: Colors.white,
                                      fontWeight: FontWeight.bold,
                                      fontSize: 13,
                                    ),
                                  ),
                                ),
                              ),
                              const SizedBox(width: 8),
                              Text(
                                index == 0 ? 'Peserta Utama' : 'Peserta Tambahan #${index + 1}',
                                style: const TextStyle(
                                  fontWeight: FontWeight.bold,
                                  fontSize: 14,
                                  color: Color(0xFF0F172A),
                                ),
                              ),
                            ],
                          ),
                          if (regProv.participants.length > 1)
                            IconButton(
                              icon: const Icon(Icons.delete_outline, color: Colors.red, size: 20),
                              onPressed: () => regProv.removeParticipant(index),
                              tooltip: 'Hapus Peserta Ini',
                            ),
                        ],
                      ),
                      const Divider(height: 20, color: Color(0xFFF1F5F9)),

                      // Category Dropdown
                      const Text(
                        'PILIHAN KATEGORI LARI',
                        style: TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: Color(0xFF64748B)),
                      ),
                      const SizedBox(height: 6),
                      Container(
                        padding: const EdgeInsets.symmetric(horizontal: 12),
                        decoration: BoxDecoration(
                          color: const Color(0xFFF8FAFC),
                          borderRadius: BorderRadius.circular(12),
                          border: Border.all(color: const Color(0xFFCBD5E1)),
                        ),
                        child: DropdownButtonHideUnderline(
                          child: DropdownButton<CategoryModel>(
                            isExpanded: true,
                            value: widget.availableCategories.firstWhere(
                              (c) => c.id == participant.category.id,
                              orElse: () => widget.availableCategories.first,
                            ),
                            items: widget.availableCategories.map((c) {
                              return DropdownMenuItem(
                                value: c,
                                child: Row(
                                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                                  children: [
                                    Text(
                                      '${c.name} (${c.distanceKm.toInt()}K)',
                                      style: const TextStyle(fontSize: 13, fontWeight: FontWeight.bold),
                                    ),
                                    Text(
                                      _currencyFormat.format(c.price),
                                      style: const TextStyle(
                                        fontSize: 12,
                                        fontWeight: FontWeight.bold,
                                        color: Color(0xFF0284C7),
                                      ),
                                    ),
                                  ],
                                ),
                              );
                            }).toList(),
                            onChanged: (newCat) {
                              if (newCat != null) {
                                regProv.updateCategory(index, newCat);
                              }
                            },
                          ),
                        ),
                      ),
                      const SizedBox(height: 14),

                      // Runner Name
                      _buildTextField(
                        controller: participant.nameController,
                        label: 'Nama Lengkap (Sesuai KTP)',
                        icon: Icons.person_outline,
                      ),
                      const SizedBox(height: 12),

                      // ID Card (KTP)
                      _buildTextField(
                        controller: participant.idCardController,
                        label: 'Nomor NIK / KTP / Paspor',
                        icon: Icons.badge_outlined,
                        keyboardType: TextInputType.number,
                      ),
                      const SizedBox(height: 12),

                      // Email & Phone in 2 columns
                      Row(
                        children: [
                          Expanded(
                            child: _buildTextField(
                              controller: participant.emailController,
                              label: 'Email',
                              icon: Icons.email_outlined,
                              keyboardType: TextInputType.emailAddress,
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: _buildTextField(
                              controller: participant.phoneController,
                              label: 'No. WhatsApp',
                              icon: Icons.phone_outlined,
                              keyboardType: TextInputType.phone,
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 16),

                      // Jersey Size Selector & 3D Interactive Viewer
                      Row(
                        mainAxisAlignment: MainAxisAlignment.spaceBetween,
                        children: [
                          const Row(
                            children: [
                              Icon(Icons.checkroom_rounded, size: 14, color: Color(0xFF0284C7)),
                              SizedBox(width: 5),
                              Text(
                                'UKURAN JERSEY DRY-FIT',
                                style: TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: Color(0xFF64748B)),
                              ),
                            ],
                          ),
                          GestureDetector(
                            onTap: () => JerseySizeDialog.show(
                              context,
                              currentSize: participant.jerseySize,
                              onSizeSelected: (size) => regProv.updateJersey(index, size),
                            ),
                            child: Container(
                              padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                              decoration: BoxDecoration(
                                color: const Color(0xFF0284C7).withValues(alpha: 0.1),
                                borderRadius: BorderRadius.circular(6),
                                border: Border.all(
                                  color: const Color(0xFF0284C7).withValues(alpha: 0.3),
                                ),
                              ),
                              child: const Row(
                                mainAxisSize: MainAxisSize.min,
                                children: [
                                  Icon(Icons.view_in_ar_rounded, size: 12, color: Color(0xFF0284C7)),
                                  SizedBox(width: 4),
                                  Text(
                                    'Putar 3D & Panduan',
                                    style: TextStyle(
                                      fontSize: 10,
                                      fontWeight: FontWeight.bold,
                                      color: Color(0xFF0284C7),
                                    ),
                                  ),
                                ],
                              ),
                            ),
                          ),
                        ],
                      ),
                      const SizedBox(height: 8),

                      // Interactive 3D Jersey Preview
                      Jersey3DViewer(
                        selectedSize: participant.jerseySize,
                        height: 210,
                        showControls: true,
                        autoRotateInitially: false,
                        onExpand: () => JerseySizeDialog.show(
                          context,
                          currentSize: participant.jerseySize,
                          onSizeSelected: (size) => regProv.updateJersey(index, size),
                        ),
                      ),
                      const SizedBox(height: 10),

                      // Size Chips
                      SingleChildScrollView(
                        scrollDirection: Axis.horizontal,
                        child: Row(
                          children: _jerseySizes.map((size) {
                            final isSelected = participant.jerseySize == size;
                            final sizeInfo = JerseySizeInfo.getInfo(size);
                            return Padding(
                              padding: const EdgeInsets.only(right: 6),
                              child: GestureDetector(
                                onTap: () => regProv.updateJersey(index, size),
                                child: Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 8),
                                  decoration: BoxDecoration(
                                    color: isSelected ? const Color(0xFF0284C7) : const Color(0xFFF1F5F9),
                                    borderRadius: BorderRadius.circular(10),
                                    border: Border.all(
                                      color: isSelected ? const Color(0xFF0284C7) : const Color(0xFFCBD5E1),
                                    ),
                                    boxShadow: isSelected
                                        ? [
                                            BoxShadow(
                                              color: const Color(0xFF0284C7).withValues(alpha: 0.25),
                                              blurRadius: 6,
                                              offset: const Offset(0, 2),
                                            ),
                                          ]
                                        : null,
                                  ),
                                  child: Column(
                                    mainAxisSize: MainAxisSize.min,
                                    children: [
                                      Text(
                                        size,
                                        style: TextStyle(
                                          color: isSelected ? Colors.white : const Color(0xFF0F172A),
                                          fontWeight: FontWeight.w900,
                                          fontSize: 13,
                                        ),
                                      ),
                                      Text(
                                        '${sizeInfo.chestWidth} cm',
                                        style: TextStyle(
                                          color: isSelected
                                              ? const Color(0xFFE0F2FE)
                                              : const Color(0xFF64748B),
                                          fontSize: 9,
                                          fontWeight: FontWeight.w600,
                                        ),
                                      ),
                                    ],
                                  ),
                                ),
                              ),
                            );
                          }).toList(),
                        ),
                      ),
                      const SizedBox(height: 8),
                      // Size recommendation subtitle
                      Builder(
                        builder: (ctx) {
                          final currentInfo = JerseySizeInfo.getInfo(participant.jerseySize);
                          return Container(
                            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 6),
                            decoration: BoxDecoration(
                              color: const Color(0xFFF8FAFC),
                              borderRadius: BorderRadius.circular(8),
                              border: Border.all(color: const Color(0xFFE2E8F0)),
                            ),
                            child: Row(
                              children: [
                                const Icon(Icons.info_outline_rounded, size: 13, color: Color(0xFF64748B)),
                                const SizedBox(width: 6),
                                Expanded(
                                  child: Text(
                                    'Size ${currentInfo.size}: Lebar ${currentInfo.chestWidth} cm, Panjang ${currentInfo.length} cm (${currentInfo.recommendation})',
                                    style: const TextStyle(
                                      fontSize: 10,
                                      color: Color(0xFF475569),
                                      fontWeight: FontWeight.w500,
                                    ),
                                  ),
                                ),
                              ],
                            ),
                          );
                        },
                      ),
                      const SizedBox(height: 16),

                      // Blood Type Selector
                      const Text(
                        'GOLONGAN DARAH (MEDIS)',
                        style: TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: Color(0xFF64748B)),
                      ),
                      const SizedBox(height: 8),
                      Row(
                        children: _bloodTypes.map((blood) {
                          final isSelected = participant.bloodType == blood;
                          return Expanded(
                            child: GestureDetector(
                              onTap: () => regProv.updateBloodType(index, blood),
                              child: Container(
                                margin: const EdgeInsets.only(right: 6),
                                padding: const EdgeInsets.symmetric(vertical: 8),
                                decoration: BoxDecoration(
                                  color: isSelected ? Colors.red.shade700 : const Color(0xFFF1F5F9),
                                  borderRadius: BorderRadius.circular(10),
                                  border: Border.all(
                                    color: isSelected ? Colors.red.shade700 : const Color(0xFFCBD5E1),
                                  ),
                                ),
                                child: Center(
                                  child: Text(
                                    blood,
                                    style: TextStyle(
                                      color: isSelected ? Colors.white : const Color(0xFF0F172A),
                                      fontWeight: FontWeight.bold,
                                      fontSize: 12,
                                    ),
                                  ),
                                ),
                              ),
                            ),
                          );
                        }).toList(),
                      ),
                      const SizedBox(height: 16),

                      // Emergency Contact
                      const Text(
                        'KONTAK DARURAT (WAJIB)',
                        style: TextStyle(fontSize: 10, fontWeight: FontWeight.bold, color: Color(0xFF64748B)),
                      ),
                      const SizedBox(height: 8),
                      Row(
                        children: [
                          Expanded(
                            child: _buildTextField(
                              controller: participant.emergencyNameController,
                              label: 'Nama Kontak (Hubungan)',
                              icon: Icons.contact_emergency_outlined,
                            ),
                          ),
                          const SizedBox(width: 10),
                          Expanded(
                            child: _buildTextField(
                              controller: participant.emergencyPhoneController,
                              label: 'No. HP Darurat',
                              icon: Icons.phone_in_talk_outlined,
                              keyboardType: TextInputType.phone,
                            ),
                          ),
                        ],
                      ),
                    ],
                  ),
                );
              }),

              // Add Participant Button
              OutlinedButton.icon(
                onPressed: () {
                  regProv.addParticipant(widget.availableCategories.first);
                },
                icon: const Icon(Icons.group_add_outlined, size: 18),
                label: const Text('Tambah Peserta Lain (Daftar Bareng)'),
                style: OutlinedButton.styleFrom(
                  foregroundColor: const Color(0xFF0284C7),
                  side: const BorderSide(color: Color(0xFF0284C7), width: 1.5),
                  padding: const EdgeInsets.symmetric(vertical: 14),
                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                ),
              ),
              const SizedBox(height: 100),
            ],
          ),
        ),
      ),

      // Bottom Checkout Summary
      bottomNavigationBar: Container(
        padding: const EdgeInsets.all(16),
        decoration: BoxDecoration(
          color: Colors.white,
          boxShadow: [
            BoxShadow(
              color: Colors.black.withOpacity(0.08),
              blurRadius: 16,
              offset: const Offset(0, -4),
            ),
          ],
        ),
        child: SafeArea(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            children: [
              if (regProv.errorMessage != null)
                Container(
                  margin: const EdgeInsets.only(bottom: 8),
                  padding: const EdgeInsets.symmetric(horizontal: 12, vertical: 6),
                  decoration: BoxDecoration(
                    color: Colors.red.shade50,
                    borderRadius: BorderRadius.circular(8),
                  ),
                  child: Text(
                    regProv.errorMessage!,
                    style: TextStyle(color: Colors.red.shade800, fontSize: 11),
                  ),
                ),
              Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Text(
                        'Total (${regProv.participants.length} Peserta):',
                        style: const TextStyle(fontSize: 12, color: Color(0xFF64748B)),
                      ),
                      Text(
                        _currencyFormat.format(regProv.totalAmount),
                        style: const TextStyle(
                          fontSize: 20,
                          fontWeight: FontWeight.w900,
                          color: Color(0xFF0284C7),
                        ),
                      ),
                    ],
                  ),
                  ElevatedButton(
                    onPressed: regProv.isLoading
                        ? null
                        : () async {
                            final nav = Navigator.of(context);
                            final order = await regProv.submitCheckout();
                            if (!mounted) return;
                            if (order != null) {
                              nav.pushReplacement(
                                MaterialPageRoute(
                                  builder: (_) => PaymentScreen(order: order),
                                ),
                              );
                            }
                          },
                    style: ElevatedButton.styleFrom(
                      backgroundColor: const Color(0xFF0284C7),
                      foregroundColor: Colors.white,
                      padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 14),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                      elevation: 2,
                    ),
                    child: regProv.isLoading
                        ? const SizedBox(
                            width: 20,
                            height: 20,
                            child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2),
                          )
                        : const Text(
                            'Lanjut Bayar',
                            style: TextStyle(fontSize: 14, fontWeight: FontWeight.bold),
                          ),
                  ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildTextField({
    required TextEditingController controller,
    required String label,
    required IconData icon,
    TextInputType keyboardType = TextInputType.text,
  }) {
    return TextFormField(
      controller: controller,
      keyboardType: keyboardType,
      style: const TextStyle(fontSize: 13, fontWeight: FontWeight.w600),
      decoration: InputDecoration(
        labelText: label,
        labelStyle: const TextStyle(fontSize: 12, color: Color(0xFF64748B)),
        prefixIcon: Icon(icon, size: 18, color: const Color(0xFF64748B)),
        contentPadding: const EdgeInsets.symmetric(horizontal: 12, vertical: 12),
        filled: true,
        fillColor: const Color(0xFFF8FAFC),
        border: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: Color(0xFFCBD5E1)),
        ),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(12),
          borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
        ),
      ),
    );
  }
}
