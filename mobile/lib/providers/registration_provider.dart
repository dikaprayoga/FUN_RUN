import 'package:flutter/material.dart';
import '../models/category_model.dart';
import '../models/order_model.dart';
import '../services/api_service.dart';

class ParticipantFormData {
  CategoryModel category;
  final TextEditingController nameController = TextEditingController();
  final TextEditingController idCardController = TextEditingController();
  final TextEditingController emailController = TextEditingController();
  final TextEditingController phoneController = TextEditingController();
  final TextEditingController emergencyNameController = TextEditingController();
  final TextEditingController emergencyPhoneController = TextEditingController();
  String bloodType;
  String jerseySize;

  ParticipantFormData({
    required this.category,
    this.bloodType = 'O',
    this.jerseySize = 'L',
    String? initialName,
    String? initialEmail,
    String? initialPhone,
  }) {
    if (initialName != null) nameController.text = initialName;
    if (initialEmail != null) emailController.text = initialEmail;
    if (initialPhone != null) phoneController.text = initialPhone;
  }

  void dispose() {
    nameController.dispose();
    idCardController.dispose();
    emailController.dispose();
    phoneController.dispose();
    emergencyNameController.dispose();
    emergencyPhoneController.dispose();
  }

  Map<String, dynamic> toMap() {
    return {
      'category_id': category.id,
      'runner_name': nameController.text.trim(),
      'runner_id_card': idCardController.text.trim(),
      'runner_email': emailController.text.trim(),
      'runner_phone': phoneController.text.trim(),
      'emergency_contact_name': emergencyNameController.text.trim(),
      'emergency_contact_phone': emergencyPhoneController.text.trim(),
      'blood_type': bloodType,
      'jersey_size': jerseySize,
    };
  }

  String? validate() {
    if (nameController.text.trim().isEmpty) return 'Nama peserta wajib diisi';
    if (idCardController.text.trim().length < 6) return 'No. KTP/NIK tidak valid';
    if (!emailController.text.contains('@')) return 'Format email tidak valid';
    if (phoneController.text.trim().length < 9) return 'No. HP tidak valid';
    if (emergencyNameController.text.trim().isEmpty) return 'Nama kontak darurat wajib diisi';
    if (emergencyPhoneController.text.trim().length < 9) return 'No. HP kontak darurat tidak valid';
    return null;
  }
}

class RegistrationProvider with ChangeNotifier {
  final ApiService _api = ApiService();

  final List<ParticipantFormData> _participants = [];
  final TextEditingController notesController = TextEditingController();
  bool _isLoading = false;
  String? _errorMessage;
  OrderModel? _lastOrder;

  List<ParticipantFormData> get participants => _participants;
  bool get isLoading => _isLoading;
  String? get errorMessage => _errorMessage;
  OrderModel? get lastOrder => _lastOrder;

  double get totalAmount {
    double total = 0;
    for (var p in _participants) {
      total += p.category.price;
    }
    return total;
  }

  void initializeWithUser({
    required CategoryModel category,
    String? userName,
    String? userEmail,
    String? userPhone,
  }) {
    clear();
    _participants.add(
      ParticipantFormData(
        category: category,
        initialName: userName,
        initialEmail: userEmail,
        initialPhone: userPhone,
      ),
    );
    notifyListeners();
  }

  void addParticipant(CategoryModel defaultCategory) {
    _participants.add(ParticipantFormData(category: defaultCategory));
    notifyListeners();
  }

  void removeParticipant(int index) {
    if (_participants.length > 1) {
      _participants[index].dispose();
      _participants.removeAt(index);
      notifyListeners();
    }
  }

  void updateCategory(int index, CategoryModel newCategory) {
    if (index >= 0 && index < _participants.length) {
      _participants[index].category = newCategory;
      notifyListeners();
    }
  }

  void updateJersey(int index, String size) {
    if (index >= 0 && index < _participants.length) {
      _participants[index].jerseySize = size;
      notifyListeners();
    }
  }

  void updateBloodType(int index, String blood) {
    if (index >= 0 && index < _participants.length) {
      _participants[index].bloodType = blood;
      notifyListeners();
    }
  }

  Future<OrderModel?> submitCheckout() async {
    // Validate all participants
    for (int i = 0; i < _participants.length; i++) {
      final err = _participants[i].validate();
      if (err != null) {
        _errorMessage = 'Peserta #${i + 1}: $err';
        notifyListeners();
        return null;
      }
    }

    _isLoading = true;
    _errorMessage = null;
    notifyListeners();

    try {
      final participantsPayload = _participants.map((p) => p.toMap()).toList();
      final res = await _api.checkout(
        participants: participantsPayload,
        notes: notesController.text.trim().isEmpty ? null : notesController.text.trim(),
      );

      final orderData = res['order'];
      _lastOrder = OrderModel.fromJson(orderData);
      _isLoading = false;
      notifyListeners();
      return _lastOrder;
    } catch (e) {
      _errorMessage = e.toString().replaceAll('Exception: ', '');
      _isLoading = false;
      notifyListeners();
      return null;
    }
  }

  void clear() {
    for (var p in _participants) {
      p.dispose();
    }
    _participants.clear();
    notesController.clear();
    _errorMessage = null;
    _lastOrder = null;
    notifyListeners();
  }
}
