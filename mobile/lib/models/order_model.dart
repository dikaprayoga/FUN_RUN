class OrderModel {
  final int id;
  final String orderNumber;
  final double totalAmount;
  final String paymentStatus;
  final String? paymentType;
  final String? snapToken;
  final String? snapRedirectUrl;
  final String? paidAt;
  final String? notes;

  OrderModel({
    required this.id,
    required this.orderNumber,
    required this.totalAmount,
    required this.paymentStatus,
    this.paymentType,
    this.snapToken,
    this.snapRedirectUrl,
    this.paidAt,
    this.notes,
  });

  factory OrderModel.fromJson(Map<String, dynamic> json) {
    return OrderModel(
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      orderNumber: json['order_number'] ?? '',
      totalAmount: (json['total_amount'] != null)
          ? double.tryParse(json['total_amount'].toString()) ?? 0.0
          : 0.0,
      paymentStatus: json['payment_status'] ?? 'pending',
      paymentType: json['payment_type'],
      snapToken: json['snap_token'],
      snapRedirectUrl: json['snap_redirect_url'],
      paidAt: json['paid_at'],
      notes: json['notes'],
    );
  }
}
