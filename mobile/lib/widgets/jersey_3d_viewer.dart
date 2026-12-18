import 'dart:math' as math;
import 'package:flutter/material.dart';

/// Data dimensi ukuran jersey resmi
class JerseySizeInfo {
  final String size;
  final int chestWidth; // cm
  final int length; // cm
  final String recommendation;

  const JerseySizeInfo({
    required this.size,
    required this.chestWidth,
    required this.length,
    required this.recommendation,
  });

  static const Map<String, JerseySizeInfo> chart = {
    'XS': JerseySizeInfo(size: 'XS', chestWidth: 44, length: 65, recommendation: 'TB 150-160 cm, BB 45-52 kg'),
    'S': JerseySizeInfo(size: 'S', chestWidth: 47, length: 68, recommendation: 'TB 160-168 cm, BB 50-60 kg'),
    'M': JerseySizeInfo(size: 'M', chestWidth: 50, length: 70, recommendation: 'TB 165-173 cm, BB 60-70 kg'),
    'L': JerseySizeInfo(size: 'L', chestWidth: 53, length: 72, recommendation: 'TB 170-178 cm, BB 70-80 kg'),
    'XL': JerseySizeInfo(size: 'XL', chestWidth: 56, length: 74, recommendation: 'TB 175-183 cm, BB 80-90 kg'),
    'XXL': JerseySizeInfo(size: 'XXL', chestWidth: 59, length: 76, recommendation: 'TB 180-188 cm, BB 90-100 kg'),
    '3XL': JerseySizeInfo(size: '3XL', chestWidth: 62, length: 78, recommendation: 'TB >185 cm, BB >100 kg'),
  };

  static JerseySizeInfo getInfo(String size) {
    return chart[size] ?? chart['L']!;
  }
}

/// Widget 3D Jersey yang dapat diputar bebas 360 derajat horizontal & miring vertikal
class Jersey3DViewer extends StatefulWidget {
  final String selectedSize;
  final double height;
  final bool showControls;
  final bool autoRotateInitially;
  final VoidCallback? onExpand;

  const Jersey3DViewer({
    super.key,
    required this.selectedSize,
    this.height = 280,
    this.showControls = true,
    this.autoRotateInitially = false,
    this.onExpand,
  });

  @override
  State<Jersey3DViewer> createState() => _Jersey3DViewerState();
}

class _Jersey3DViewerState extends State<Jersey3DViewer>
    with SingleTickerProviderStateMixin {
  double _angleY = 0.0; // Rotasi horizontal (0 - 2*pi)
  double _tiltX = -0.05; // Sedikit miring ke depan untuk sudut 3D natural
  bool _isAutoRotating = false;

  late AnimationController _autoRotateController;

  @override
  void initState() {
    super.initState();
    _isAutoRotating = widget.autoRotateInitially;
    _autoRotateController = AnimationController(
      vsync: this,
      duration: const Duration(seconds: 8),
    )..addListener(() {
        if (_isAutoRotating) {
          setState(() {
            _angleY = (_angleY + 0.02) % (2 * math.pi);
          });
        }
      });

    if (_isAutoRotating) {
      _autoRotateController.repeat();
    }
  }

  @override
  void dispose() {
    _autoRotateController.dispose();
    super.dispose();
  }

  void _toggleAutoRotate() {
    setState(() {
      _isAutoRotating = !_isAutoRotating;
      if (_isAutoRotating) {
        _autoRotateController.repeat();
      } else {
        _autoRotateController.stop();
      }
    });
  }

  void _rotateTo(double targetY, double targetX) {
    setState(() {
      _isAutoRotating = false;
      _autoRotateController.stop();
      _angleY = targetY % (2 * math.pi);
      _tiltX = targetX;
    });
  }

  @override
  Widget build(BuildContext context) {
    // Tentukan apakah sedang melihat tampak depan atau tampak belakang
    // cos(_angleY) >= 0 adalah tampak depan, < 0 adalah tampak belakang
    final normalizedAngle = (_angleY % (2 * math.pi) + (2 * math.pi)) % (2 * math.pi);
    final isFront = math.cos(normalizedAngle) >= 0;

    // Hitung intensitas pencahayaan berdasarkan sudut rotasi
    final lightIntensity = 0.85 + 0.15 * math.cos(normalizedAngle);

    final sizeInfo = JerseySizeInfo.getInfo(widget.selectedSize);

    return Container(
      height: widget.height,
      decoration: BoxDecoration(
        gradient: const RadialGradient(
          center: Alignment(0, -0.2),
          radius: 0.9,
          colors: [
            Color(0xFF1E293B), // Slate 800
            Color(0xFF0F172A), // Slate 900
          ],
        ),
        borderRadius: BorderRadius.circular(20),
        boxShadow: [
          BoxShadow(
            color: const Color(0xFF0284C7).withValues(alpha: 0.2),
            blurRadius: 16,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: ClipRRect(
        borderRadius: BorderRadius.circular(20),
        child: Stack(
          children: [
            // Background Grid Tech Sport Pattern
            Positioned.fill(
              child: CustomPaint(
                painter: _TechGridPainter(),
              ),
            ),

            // Top Status Badge: Sisi Tampilan & Ukuran
            Positioned(
              top: 12,
              left: 14,
              right: 14,
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  // Badge Sisi (Depan / Belakang)
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                    decoration: BoxDecoration(
                      color: const Color(0xFF38BDF8).withValues(alpha: 0.15),
                      borderRadius: BorderRadius.circular(20),
                      border: Border.all(
                        color: const Color(0xFF38BDF8).withValues(alpha: 0.4),
                      ),
                    ),
                    child: Row(
                      mainAxisSize: MainAxisSize.min,
                      children: [
                        Icon(
                          isFront ? Icons.visibility_rounded : Icons.replay_rounded,
                          color: const Color(0xFF38BDF8),
                          size: 13,
                        ),
                        const SizedBox(width: 5),
                        Text(
                          isFront ? 'TAMPAK DEPAN (3D)' : 'TAMPAK BELAKANG (3D)',
                          style: const TextStyle(
                            color: Color(0xFFE0F2FE),
                            fontSize: 10,
                            fontWeight: FontWeight.bold,
                            letterSpacing: 0.5,
                          ),
                        ),
                      ],
                    ),
                  ),

                  // Badge Ukuran & Dimensi
                  Container(
                    padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
                    decoration: BoxDecoration(
                      color: const Color(0xFFF97316).withValues(alpha: 0.2),
                      borderRadius: BorderRadius.circular(20),
                      border: Border.all(
                        color: const Color(0xFFF97316).withValues(alpha: 0.5),
                      ),
                    ),
                    child: Text(
                      'SIZE ${sizeInfo.size} • ${sizeInfo.chestWidth}x${sizeInfo.length} cm',
                      style: const TextStyle(
                        color: Color(0xFFFDBA74),
                        fontSize: 10,
                        fontWeight: FontWeight.w800,
                        letterSpacing: 0.5,
                      ),
                    ),
                  ),
                ],
              ),
            ),

            // Touch Area & 3D Interactive Render
            Positioned.fill(
              child: GestureDetector(
                onPanStart: (_) {
                  if (_isAutoRotating) {
                    setState(() {
                      _isAutoRotating = false;
                      _autoRotateController.stop();
                    });
                  }
                },
                onPanUpdate: (details) {
                  setState(() {
                    _angleY += details.delta.dx * 0.015;
                    _tiltX -= details.delta.dy * 0.008;
                    // Batasi tilt vertikal agar tetap proporsional
                    _tiltX = _tiltX.clamp(-0.4, 0.3);
                  });
                },
                child: Center(
                  child: Column(
                    mainAxisAlignment: MainAxisAlignment.center,
                    children: [
                      const SizedBox(height: 20),
                      // 3D Transformed Jersey Object
                      Transform(
                        alignment: Alignment.center,
                        transform: Matrix4.identity()
                          ..setEntry(3, 2, 0.0018) // Efek perspektif 3D
                          ..rotateX(_tiltX)
                          ..rotateY(_angleY),
                        child: CustomPaint(
                          size: const Size(190, 175),
                          painter: JerseyMeshPainter(
                            isFront: isFront,
                            selectedSize: widget.selectedSize,
                            lightIntensity: lightIntensity,
                            rotationAngle: normalizedAngle,
                          ),
                        ),
                      ),

                      // Floating Reflection / Bayangan di Lantai
                      Transform(
                        alignment: Alignment.center,
                        transform: Matrix4.identity()
                          ..rotateX(1.3)
                          ..rotateZ(_angleY * 0.5),
                        child: Container(
                          width: 140,
                          height: 36,
                          decoration: BoxDecoration(
                            borderRadius: BorderRadius.circular(70),
                            gradient: RadialGradient(
                              colors: [
                                const Color(0xFF0284C7).withValues(alpha: 0.35),
                                Colors.transparent,
                              ],
                            ),
                          ),
                        ),
                      ),
                    ],
                  ),
                ),
              ),
            ),

            // Petunjuk Gestur Swipe
            Positioned(
              bottom: widget.showControls ? 48 : 10,
              left: 0,
              right: 0,
              child: Center(
                child: Container(
                  padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 3),
                  decoration: BoxDecoration(
                    color: Colors.black.withValues(alpha: 0.4),
                    borderRadius: BorderRadius.circular(12),
                  ),
                  child: const Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      Icon(Icons.swipe_outlined, size: 12, color: Color(0xFF94A3B8)),
                      SizedBox(width: 4),
                      Text(
                        'Geser layar untuk memutar 360°',
                        style: TextStyle(fontSize: 9, color: Color(0xFF94A3B8)),
                      ),
                    ],
                  ),
                ),
              ),
            ),

            // Kontrol Navigasi Rotasi Cepat & Auto Spin
            if (widget.showControls)
              Positioned(
                bottom: 8,
                left: 12,
                right: 12,
                child: Row(
                  mainAxisAlignment: MainAxisAlignment.spaceBetween,
                  children: [
                    // Tombol Flip Depan / Belakang
                    Row(
                      children: [
                        _buildQuickButton(
                          label: 'Depan',
                          icon: Icons.rotate_left,
                          isActive: isFront && (_angleY % (2 * math.pi)).abs() < 0.3,
                          onTap: () => _rotateTo(0.0, -0.05),
                        ),
                        const SizedBox(width: 6),
                        _buildQuickButton(
                          label: 'Belakang',
                          icon: Icons.rotate_right,
                          isActive: !isFront && ((_angleY - math.pi) % (2 * math.pi)).abs() < 0.3,
                          onTap: () => _rotateTo(math.pi, -0.05),
                        ),
                      ],
                    ),

                    // Tombol Auto-Spin & Expand Modal
                    Row(
                      children: [
                        _buildQuickButton(
                          label: _isAutoRotating ? 'Jeda' : 'Putar 360°',
                          icon: _isAutoRotating ? Icons.pause_circle_outline : Icons.play_circle_outline,
                          isActive: _isAutoRotating,
                          onTap: _toggleAutoRotate,
                        ),
                        if (widget.onExpand != null) ...[
                          const SizedBox(width: 6),
                          GestureDetector(
                            onTap: widget.onExpand,
                            child: Container(
                              padding: const EdgeInsets.all(6),
                              decoration: BoxDecoration(
                                color: const Color(0xFF0284C7),
                                borderRadius: BorderRadius.circular(8),
                              ),
                              child: const Icon(
                                Icons.fullscreen_rounded,
                                color: Colors.white,
                                size: 16,
                              ),
                            ),
                          ),
                        ],
                      ],
                    ),
                  ],
                ),
              ),
          ],
        ),
      ),
    );
  }

  Widget _buildQuickButton({
    required String label,
    required IconData icon,
    required bool isActive,
    required VoidCallback onTap,
  }) {
    return GestureDetector(
      onTap: onTap,
      child: Container(
        padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 5),
        decoration: BoxDecoration(
          color: isActive
              ? const Color(0xFF0284C7).withValues(alpha: 0.85)
              : Colors.white.withValues(alpha: 0.1),
          borderRadius: BorderRadius.circular(8),
          border: Border.all(
            color: isActive
                ? const Color(0xFF38BDF8)
                : Colors.white.withValues(alpha: 0.15),
          ),
        ),
        child: Row(
          mainAxisSize: MainAxisSize.min,
          children: [
            Icon(icon, size: 12, color: isActive ? Colors.white : const Color(0xFFCBD5E1)),
            const SizedBox(width: 4),
            Text(
              label,
              style: TextStyle(
                fontSize: 10,
                fontWeight: FontWeight.w600,
                color: isActive ? Colors.white : const Color(0xFFCBD5E1),
              ),
            ),
          ],
        ),
      ),
    );
  }
}

/// CustomPainter untuk menggambar pola Tech Grid di background
class _TechGridPainter extends CustomPainter {
  @override
  void paint(Canvas canvas, Size size) {
    final paint = Paint()
      ..color = Colors.white.withValues(alpha: 0.03)
      ..strokeWidth = 1.0;

    const step = 20.0;
    for (double x = 0; x < size.width; x += step) {
      canvas.drawLine(Offset(x, 0), Offset(x, size.height), paint);
    }
    for (double y = 0; y < size.height; y += step) {
      canvas.drawLine(Offset(0, y), Offset(size.width, y), paint);
    }
  }

  @override
  bool shouldRepaint(covariant CustomPainter oldDelegate) => false;
}

/// CustomPainter yang menggambar detail grafis Jersey Running Dry-Fit 3D
class JerseyMeshPainter extends CustomPainter {
  final bool isFront;
  final String selectedSize;
  final double lightIntensity;
  final double rotationAngle;

  JerseyMeshPainter({
    required this.isFront,
    required this.selectedSize,
    required this.lightIntensity,
    required this.rotationAngle,
  });

  @override
  void paint(Canvas canvas, Size size) {
    final w = size.width;
    final h = size.height;
    final centerX = w / 2;
    final centerY = h / 2;

    canvas.save();
    canvas.translate(centerX, centerY);

    // Skala kanvas agar gambar proporsional
    final scale = h / 200.0;
    canvas.scale(scale, scale);

    // Jika tampak belakang, gambar dari sisi belakang dengan orientasi benar
    if (!isFront) {
      // Balik sumbu X agar teks dan logo belakang terbaca dengan benar
      canvas.scale(-1.0, 1.0);
    }

    _drawJerseySilhouette(canvas);
    _drawSleeveAccents(canvas);
    _drawVentilationMesh(canvas);

    if (isFront) {
      _drawFrontGraphics(canvas);
    } else {
      _drawBackGraphics(canvas);
    }

    _drawCollar(canvas);
    _drawLightingAndSheen(canvas);

    canvas.restore();
  }

  /// Gambar siluet badan jersey & lengan
  void _drawJerseySilhouette(Canvas canvas) {
    // Jalur poligon baju jersey
    final path = Path();

    // Kerah atas tengah
    path.moveTo(-28, -75);
    // Bahu kiri
    path.lineTo(-65, -68);
    // Ujung lengan kiri
    path.lineTo(-102, -26);
    // Bukaan lengan kiri
    path.lineTo(-84, 0);
    // Ketiak kiri
    path.lineTo(-58, -16);
    // Pinggang kiri ke bawah
    path.lineTo(-54, 88);
    // Keliman bawah (lengkung atletik)
    path.quadraticBezierTo(0, 93, 54, 88);
    // Pinggang kanan ke ketiak kanan
    path.lineTo(58, -16);
    // Bukaan lengan kanan
    path.lineTo(84, 0);
    // Ujung lengan kanan
    path.lineTo(102, -26);
    // Bahu kanan
    path.lineTo(65, -68);
    // Kerah kanan
    path.lineTo(28, -75);

    // Kerah lengkung atas (V-neck atletik)
    if (isFront) {
      path.quadraticBezierTo(0, -52, -28, -75);
    } else {
      path.quadraticBezierTo(0, -70, -28, -75);
    }
    path.close();

    // Gradient warna bahan utama jersey: Electric Sky Blue ke Deep Navy Ocean
    final baseGradient = LinearGradient(
      begin: const Alignment(-0.8, -1.0),
      end: const Alignment(0.8, 1.0),
      colors: [
        const Color(0xFF0284C7), // Sky Blue 600
        const Color(0xFF0369A1), // Sky Blue 700
        const Color(0xFF0F172A), // Slate 900
      ],
      stops: const [0.0, 0.6, 1.0],
    );

    final paint = Paint()
      ..shader = baseGradient.createShader(const Rect.fromLTWH(-110, -80, 220, 180))
      ..style = PaintingStyle.fill;

    // Gambar bayangan halus jersey
    final shadowPaint = Paint()
      ..color = Colors.black.withValues(alpha: 0.35)
      ..maskFilter = const MaskFilter.blur(BlurStyle.normal, 8);
    canvas.drawPath(path, shadowPaint);

    // Gambar bodi utama
    canvas.drawPath(path, paint);

    // Garis tepi kontur jersey
    final strokePaint = Paint()
      ..color = const Color(0xFF38BDF8).withValues(alpha: 0.4)
      ..strokeWidth = 1.2
      ..style = PaintingStyle.stroke;
    canvas.drawPath(path, strokePaint);
  }

  /// Gambar corak aerodinamis & strip kecepatan di lengan
  void _drawSleeveAccents(Canvas canvas) {
    final stripePaint = Paint()
      ..color = const Color(0xFFF97316) // Vibrant Orange
      ..strokeWidth = 3.5
      ..style = PaintingStyle.stroke;

    // Strip di lengan kiri
    final leftStripe = Path()
      ..moveTo(-65, -68)
      ..lineTo(-102, -26);
    canvas.drawPath(leftStripe, stripePaint);

    // Strip di lengan kanan
    final rightStripe = Path()
      ..moveTo(65, -68)
      ..lineTo(102, -26);
    canvas.drawPath(rightStripe, stripePaint);

    // Strip aksen neon sekunder
    final neonPaint = Paint()
      ..color = const Color(0xFFFBBF24) // Neon Gold
      ..strokeWidth = 1.5
      ..style = PaintingStyle.stroke;

    final leftNeon = Path()
      ..moveTo(-62, -64)
      ..lineTo(-97, -22);
    canvas.drawPath(leftNeon, neonPaint);

    final rightNeon = Path()
      ..moveTo(62, -64)
      ..lineTo(97, -22);
    canvas.drawPath(rightNeon, neonPaint);
  }

  /// Gambar panel jaring ventilasi dry-fit di bagian samping tubuh
  void _drawVentilationMesh(Canvas canvas) {
    final meshPaint = Paint()
      ..color = const Color(0xFF0F172A).withValues(alpha: 0.6)
      ..style = PaintingStyle.fill;

    // Panel samping kiri
    final leftMesh = Path()
      ..moveTo(-58, -16)
      ..lineTo(-44, 20)
      ..lineTo(-46, 86)
      ..lineTo(-54, 88)
      ..close();
    canvas.drawPath(leftMesh, meshPaint);

    // Panel samping kanan
    final rightMesh = Path()
      ..moveTo(58, -16)
      ..lineTo(44, 20)
      ..lineTo(46, 86)
      ..lineTo(54, 88)
      ..close();
    canvas.drawPath(rightMesh, meshPaint);

    // Garis strip neon pemisah panel samping
    final panelBorder = Paint()
      ..color = const Color(0xFFF97316).withValues(alpha: 0.7)
      ..strokeWidth = 1.2
      ..style = PaintingStyle.stroke;
    canvas.drawPath(leftMesh, panelBorder);
    canvas.drawPath(rightMesh, panelBorder);
  }

  /// Desain Grafis Sisi Depan: Logo Fun Run, Speed Lines, Sponsor, & Label Ukuran
  void _drawFrontGraphics(Canvas canvas) {
    // 1. Dynamic Speed Chevron Lines (Garis Kecepatan Diagonal di Dada)
    final chevronPaint = Paint()
      ..shader = const LinearGradient(
        colors: [Colors.transparent, Color(0xFFF97316), Color(0xFF38BDF8), Colors.transparent],
        stops: [0.0, 0.4, 0.7, 1.0],
      ).createShader(const Rect.fromLTWH(-50, -10, 100, 60))
      ..strokeWidth = 2.0
      ..style = PaintingStyle.stroke;

    for (int i = 0; i < 4; i++) {
      final yOffset = -5.0 + (i * 12.0);
      final cPath = Path()
        ..moveTo(-42, yOffset + 6)
        ..lineTo(0, yOffset - 4)
        ..lineTo(42, yOffset + 6);
      canvas.drawPath(cPath, chevronPaint);
    }

    // 2. Logo Lari di Dada Kiri (Runner Silhouette Badge)
    final badgeRect = RRect.fromRectAndRadius(
      const Rect.fromLTWH(-36, -42, 24, 24),
      const Radius.circular(6),
    );
    final badgePaint = Paint()
      ..shader = const LinearGradient(
        colors: [Color(0xFFF97316), Color(0xFFEA580C)],
      ).createShader(const Rect.fromLTWH(-36, -42, 24, 24));
    canvas.drawRRect(badgeRect, badgePaint);

    // Ikon pelari putih di dalam badge
    final iconPaint = Paint()
      ..color = Colors.white
      ..strokeWidth = 2.0
      ..strokeCap = StrokeCap.round
      ..style = PaintingStyle.stroke;
    // Kepala
    canvas.drawCircle(const Offset(-24, -36), 2.5, Paint()..color = Colors.white);
    // Badan & Kaki lari
    final runnerBody = Path()
      ..moveTo(-24, -33)
      ..lineTo(-24, -26)
      ..lineTo(-20, -22);
    canvas.drawPath(runnerBody, iconPaint);
    final runnerLeg = Path()
      ..moveTo(-24, -28)
      ..lineTo(-28, -23);
    canvas.drawPath(runnerLeg, iconPaint);

    // 3. Teks Event di Dada Kanan: "SMAKZIE RUN"
    _drawText(
      canvas,
      text: 'SMAKZIE',
      offset: const Offset(-8, -43),
      fontSize: 8.5,
      fontWeight: FontWeight.w900,
      color: Colors.white,
      letterSpacing: 1.5,
    );
    _drawText(
      canvas,
      text: 'FUN RUN 2026',
      offset: const Offset(-8, -32),
      fontSize: 10.0,
      fontWeight: FontWeight.w900,
      color: const Color(0xFF38BDF8),
      letterSpacing: 1.0,
    );

    // 4. Center Typography: "RUN FOR CHARITY"
    _drawText(
      canvas,
      text: 'RUN THE CITY • 2026',
      offset: const Offset(0, 48),
      fontSize: 6.5,
      fontWeight: FontWeight.bold,
      color: Colors.white.withValues(alpha: 0.8),
      letterSpacing: 1.5,
      isCenter: true,
    );

    // 5. Woven Hem Tag Label di Bawah Kiri (Menampilkan Ukuran Jersey Terpilih)
    final tagRect = RRect.fromRectAndRadius(
      const Rect.fromLTWH(-48, 70, 36, 14),
      const Radius.circular(3),
    );
    canvas.drawRRect(
      tagRect,
      Paint()..color = const Color(0xFF0F172A),
    );
    canvas.drawRRect(
      tagRect,
      Paint()
        ..color = const Color(0xFFF97316)
        ..strokeWidth = 0.8
        ..style = PaintingStyle.stroke,
    );

    _drawText(
      canvas,
      text: 'OFFICIAL [ $selectedSize ]',
      offset: const Offset(-30, 72),
      fontSize: 5.5,
      fontWeight: FontWeight.bold,
      color: const Color(0xFFFDBA74),
      letterSpacing: 0.5,
      isCenter: true,
    );
  }

  /// Desain Grafis Sisi Belakang: Strip Reflektif, Finisher, BIB Area, & Tagline
  void _drawBackGraphics(Canvas canvas) {
    // 1. Reflective Strip Keamanan di Punggung Atas
    final reflectPaint = Paint()
      ..shader = const LinearGradient(
        colors: [Colors.transparent, Color(0xFFF8FAFC), Colors.transparent],
      ).createShader(const Rect.fromLTWH(-40, -50, 80, 5))
      ..strokeWidth = 3.5
      ..style = PaintingStyle.stroke;
    canvas.drawLine(const Offset(-40, -50), const Offset(40, -50), reflectPaint);

    // 2. Bold Finisher Typography
    _drawText(
      canvas,
      text: 'FINISHER',
      offset: const Offset(0, -36),
      fontSize: 14.0,
      fontWeight: FontWeight.w900,
      color: Colors.white,
      letterSpacing: 3.0,
      isCenter: true,
    );

    _drawText(
      canvas,
      text: 'NEVER STOP RUNNING',
      offset: const Offset(0, -20),
      fontSize: 6.5,
      fontWeight: FontWeight.w700,
      color: const Color(0xFFF97316),
      letterSpacing: 2.0,
      isCenter: true,
    );

    // 3. Runner BIB Frame Box di Punggung Tengah
    final bibBox = RRect.fromRectAndRadius(
      const Rect.fromLTWH(-35, -5, 70, 48),
      const Radius.circular(6),
    );
    canvas.drawRRect(
      bibBox,
      Paint()..color = Colors.white.withValues(alpha: 0.08),
    );
    canvas.drawRRect(
      bibBox,
      Paint()
        ..color = const Color(0xFF38BDF8).withValues(alpha: 0.5)
        ..strokeWidth = 1.0
        ..style = PaintingStyle.stroke,
    );

    // Text BIB Placeholder di Belakang
    _drawText(
      canvas,
      text: 'SMAKZIE FUN RUN',
      offset: const Offset(0, -1),
      fontSize: 5.5,
      fontWeight: FontWeight.bold,
      color: const Color(0xFF94A3B8),
      letterSpacing: 1.0,
      isCenter: true,
    );

    _drawText(
      canvas,
      text: '2026',
      offset: const Offset(0, 8),
      fontSize: 18.0,
      fontWeight: FontWeight.w900,
      color: Colors.white,
      letterSpacing: 2.0,
      isCenter: true,
    );

    // Ukuran Baju di Bagian Bawah BIB
    _drawText(
      canvas,
      text: 'SIZE: $selectedSize',
      offset: const Offset(0, 31),
      fontSize: 7.0,
      fontWeight: FontWeight.w800,
      color: const Color(0xFFF97316),
      letterSpacing: 1.5,
      isCenter: true,
    );

    // 4. Tagline Bawah
    _drawText(
      canvas,
      text: 'KEEP GOING • FINISH STRONG',
      offset: const Offset(0, 60),
      fontSize: 6.0,
      fontWeight: FontWeight.bold,
      color: const Color(0xFF64748B),
      letterSpacing: 1.0,
      isCenter: true,
    );
  }

  /// Gambar Kerah Jersey (V-Neck Sporty)
  void _drawCollar(Canvas canvas) {
    final collarPath = Path();
    collarPath.moveTo(-28, -75);
    if (isFront) {
      collarPath.quadraticBezierTo(0, -52, 28, -75);
      collarPath.quadraticBezierTo(0, -58, -28, -75);
    } else {
      collarPath.quadraticBezierTo(0, -70, 28, -75);
      collarPath.quadraticBezierTo(0, -74, -28, -75);
    }
    collarPath.close();

    final collarPaint = Paint()
      ..color = const Color(0xFFF97316) // Sport Orange Collar Trim
      ..style = PaintingStyle.fill;
    canvas.drawPath(collarPath, collarPaint);

    final collarInner = Paint()
      ..color = const Color(0xFF0F172A)
      ..style = PaintingStyle.stroke
      ..strokeWidth = 1.0;
    canvas.drawPath(collarPath, collarInner);
  }

  /// Shading Pencahayaan 3D untuk mensimulasikan pencahayaan kain sintetis
  void _drawLightingAndSheen(Canvas canvas) {
    // Dynamic specular sheen based on lightIntensity
    final sheenPaint = Paint()
      ..shader = LinearGradient(
        begin: Alignment(-1.0 + (lightIntensity - 0.85) * 2, -1.0),
        end: Alignment(1.0 + (lightIntensity - 0.85) * 2, 1.0),
        colors: [
          Colors.white.withValues(alpha: 0.15 * lightIntensity),
          Colors.transparent,
          Colors.black.withValues(alpha: 0.25 * (1.1 - lightIntensity)),
        ],
        stops: const [0.0, 0.45, 1.0],
      ).createShader(const Rect.fromLTWH(-110, -80, 220, 180))
      ..style = PaintingStyle.fill;

    // Clip to jersey shape
    final clipPath = Path()
      ..moveTo(-28, -75)
      ..lineTo(-65, -68)
      ..lineTo(-102, -26)
      ..lineTo(-84, 0)
      ..lineTo(-58, -16)
      ..lineTo(-54, 88)
      ..quadraticBezierTo(0, 93, 54, 88)
      ..lineTo(58, -16)
      ..lineTo(84, 0)
      ..lineTo(102, -26)
      ..lineTo(65, -68)
      ..lineTo(28, -75);
    if (isFront) {
      clipPath.quadraticBezierTo(0, -52, -28, -75);
    } else {
      clipPath.quadraticBezierTo(0, -70, -28, -75);
    }
    clipPath.close();

    canvas.save();
    canvas.clipPath(clipPath);
    canvas.drawRect(const Rect.fromLTWH(-110, -80, 220, 180), sheenPaint);
    canvas.restore();
  }

  /// Helper untuk menuliskan teks dengan rapi di kanvas
  void _drawText(
    Canvas canvas, {
    required String text,
    required Offset offset,
    required double fontSize,
    required FontWeight fontWeight,
    required Color color,
    double letterSpacing = 0.0,
    bool isCenter = false,
  }) {
    final textSpan = TextSpan(
      text: text,
      style: TextStyle(
        fontSize: fontSize,
        fontWeight: fontWeight,
        color: color,
        letterSpacing: letterSpacing,
        fontFamily: 'Roboto',
      ),
    );

    final textPainter = TextPainter(
      text: textSpan,
      textDirection: TextDirection.ltr,
    )..layout();

    final drawOffset = isCenter
        ? Offset(offset.dx - (textPainter.width / 2), offset.dy)
        : offset;

    textPainter.paint(canvas, drawOffset);
  }

  @override
  bool shouldRepaint(covariant JerseyMeshPainter oldDelegate) {
    return oldDelegate.isFront != isFront ||
        oldDelegate.selectedSize != selectedSize ||
        oldDelegate.lightIntensity != lightIntensity ||
        oldDelegate.rotationAngle != rotationAngle;
  }
}
