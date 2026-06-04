class SavedSize {
  final int? id;
  final int sizeTypeId;
  final String label;
  final String value;
  final String unit;
  final String createdAt;

  SavedSize({
    this.id,
    required this.sizeTypeId,
    required this.label,
    required this.value,
    this.unit = 'cm',
    String? createdAt,
  }) : createdAt = createdAt ?? DateTime.now().toIso8601String();

  Map<String, dynamic> toMap() => {
        'id': id,
        'size_type_id': sizeTypeId,
        'label': label,
        'value': value,
        'unit': unit,
        'created_at': createdAt,
      };

  static SavedSize fromMap(Map<String, dynamic> m) => SavedSize(
        id: m['id'] as int?,
        sizeTypeId: m['size_type_id'] as int,
        label: m['label'] as String,
        value: m['value'] as String,
        unit: m['unit'] as String? ?? 'cm',
        createdAt: m['created_at'] as String?,
      );
}
