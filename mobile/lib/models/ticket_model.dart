class TicketModel {
  final int id;
  final String ticketCode;
  final String? bibNumber;
  final String qrCodeHash;
  final String runnerName;
  final String runnerIdCard;
  final String runnerEmail;
  final String runnerPhone;
  final String emergencyContactName;
  final String emergencyContactPhone;
  final String bloodType;
  final String jerseySize;
  final bool isRacePackCollected;
  final String? racePackCollectedAt;
  final bool isCheckedIn;
  final String? checkedInAt;
  final String categoryName;
  final double distanceKm;
  final String eventTitle;
  final String eventDate;
  final String startTime;
  final String location;
  final String? rpcLocation;
  final String pdfUrl;

  TicketModel({
    required this.id,
    required this.ticketCode,
    this.bibNumber,
    required this.qrCodeHash,
    required this.runnerName,
    required this.runnerIdCard,
    required this.runnerEmail,
    required this.runnerPhone,
    required this.emergencyContactName,
    required this.emergencyContactPhone,
    required this.bloodType,
    required this.jerseySize,
    required this.isRacePackCollected,
    this.racePackCollectedAt,
    required this.isCheckedIn,
    this.checkedInAt,
    required this.categoryName,
    required this.distanceKm,
    required this.eventTitle,
    required this.eventDate,
    required this.startTime,
    required this.location,
    this.rpcLocation,
    required this.pdfUrl,
  });

  factory TicketModel.fromJson(Map<String, dynamic> json) {
    var cat = json['category'] as Map<String, dynamic>? ?? {};
    var evt = json['event'] as Map<String, dynamic>? ?? {};

    return TicketModel(
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      ticketCode: json['ticket_code'] ?? '',
      bibNumber: json['bib_number'],
      qrCodeHash: json['qr_code_hash'] ?? json['ticket_code'] ?? '',
      runnerName: json['runner_name'] ?? '',
      runnerIdCard: json['runner_id_card'] ?? '',
      runnerEmail: json['runner_email'] ?? '',
      runnerPhone: json['runner_phone'] ?? '',
      emergencyContactName: json['emergency_contact_name'] ?? '',
      emergencyContactPhone: json['emergency_contact_phone'] ?? '',
      bloodType: json['blood_type'] ?? 'O',
      jerseySize: json['jersey_size'] ?? 'L',
      isRacePackCollected: json['is_race_pack_collected'] == true || json['is_race_pack_collected'] == 1,
      racePackCollectedAt: json['race_pack_collected_at'],
      isCheckedIn: json['is_checked_in'] == true || json['is_checked_in'] == 1,
      checkedInAt: json['checked_in_at'],
      categoryName: cat['name'] ?? '',
      distanceKm: (cat['distance_km'] != null)
          ? double.tryParse(cat['distance_km'].toString()) ?? 5.0
          : 5.0,
      eventTitle: evt['title'] ?? 'SMAKZIE FUN RUN 2026',
      eventDate: evt['event_date'] ?? '',
      startTime: evt['start_time'] ?? '06:00 WIB',
      location: evt['location'] ?? '',
      rpcLocation: evt['rpc_location'],
      pdfUrl: json['pdf_url'] ?? '',
    );
  }
}
