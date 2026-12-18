import 'category_model.dart';

class EventModel {
  final int id;
  final String title;
  final String slug;
  final String description;
  final String eventDate;
  final String eventDateFormatted;
  final String startTime;
  final String location;
  final String? locationMapUrl;
  final String? bannerImage;
  final String? routeImage;
  final String registrationStart;
  final String registrationEnd;
  final String? rpcStartDate;
  final String? rpcEndDate;
  final String? rpcLocation;
  final String? rpcRules;
  final String status;
  final List<CategoryModel> categories;

  EventModel({
    required this.id,
    required this.title,
    required this.slug,
    required this.description,
    required this.eventDate,
    required this.eventDateFormatted,
    required this.startTime,
    required this.location,
    this.locationMapUrl,
    this.bannerImage,
    this.routeImage,
    required this.registrationStart,
    required this.registrationEnd,
    this.rpcStartDate,
    this.rpcEndDate,
    this.rpcLocation,
    this.rpcRules,
    required this.status,
    required this.categories,
  });

  factory EventModel.fromJson(Map<String, dynamic> json) {
    var rawCats = json['categories'] as List? ?? [];
    List<CategoryModel> cats =
        rawCats.map((c) => CategoryModel.fromJson(c)).toList();

    return EventModel(
      id: json['id'] is int ? json['id'] : int.parse(json['id'].toString()),
      title: json['title'] ?? '',
      slug: json['slug'] ?? '',
      description: json['description'] ?? '',
      eventDate: json['event_date'] ?? '',
      eventDateFormatted: json['event_date_formatted'] ?? json['event_date'] ?? '',
      startTime: json['start_time'] ?? '06:00 WIB',
      location: json['location'] ?? '',
      locationMapUrl: json['location_map_url'],
      bannerImage: json['banner_image'],
      routeImage: json['route_image'],
      registrationStart: json['registration_start'] ?? '',
      registrationEnd: json['registration_end'] ?? '',
      rpcStartDate: json['rpc_start_date'],
      rpcEndDate: json['rpc_end_date'],
      rpcLocation: json['rpc_location'],
      rpcRules: json['rpc_rules'],
      status: json['status'] ?? 'active',
      categories: cats,
    );
  }
}
