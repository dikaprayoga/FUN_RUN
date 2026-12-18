import 'package:flutter/foundation.dart';
import '../models/event_model.dart';
import '../services/api_service.dart';

class EventProvider with ChangeNotifier {
  final ApiService _api = ApiService();

  EventModel? _event;
  bool _isLoading = false;
  String? _errorMessage;

  EventModel? get event => _event;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  Future<void> fetchActiveEvent() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final data = await _api.getActiveEvent();
      _event = EventModel.fromJson(data);
      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString().replaceAll('Exception: ', '');
      _isLoading = false;
      notifyListeners();
    }
  }
}
