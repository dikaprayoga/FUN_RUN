class CategoryModel {
  final int id;
  final String name;
  final double distanceKm;
  final double price;
  final int quota;
  final int soldCount;
  final int remainingQuota;
  final String bibPrefix;
  final String? description;

  CategoryModel({
    required this.id,
    required this.name,
    required this.distanceKm,
    required this.price,
    required this.quota,
    required this.soldCount,
    required this.remainingQuota,
    required this.bibPrefix,
    this.description,
  });

  factory CategoryModel.fromJson(Map<String, dynamic> json) {
    return CategoryModel(
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      name: json['name'] ?? '',
      distanceKm: (json['distance_km'] != null)
          ? double.tryParse(json['distance_km'].toString()) ?? 5.0
          : 5.0,
      price: (json['price'] != null)
          ? double.tryParse(json['price'].toString()) ?? 0.0
          : 0.0,
      quota: json['quota'] is int ? json['quota'] : int.tryParse(json['quota'].toString()) ?? 0,
      soldCount: json['sold_count'] is int ? json['sold_count'] : int.tryParse(json['sold_count'].toString()) ?? 0,
      remainingQuota: json['remaining_quota'] is int ? json['remaining_quota'] : int.tryParse(json['remaining_quota'].toString()) ?? 0,
      bibPrefix: json['bib_prefix'] ?? 'RUN',
      description: json['description'],
    );
  }
}
