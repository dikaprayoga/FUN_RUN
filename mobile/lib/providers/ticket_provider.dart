import 'package:flutter/foundation.dart';
import '../models/ticket_model.dart';
import '../services/api_service.dart';

class TicketProvider with ChangeNotifier {
  final ApiService _api = ApiService();

  List<TicketModel> _tickets = [];
  bool _isLoading = false;
  String? _errorMessage;

  List<TicketModel> get tickets => _tickets;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;

  Future<void> fetchTickets() async {
    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final data = await _api.getMyTickets();
      _tickets = data.map((t) => TicketModel.fromJson(t)).toList();
      _isLoading = false;
      notifyListeners();
    } catch (e) {
      _errorMessage = e.toString().replaceAll('Exception: ', '');
      _isLoading = false;
      notifyListeners();
    }
  }
}
