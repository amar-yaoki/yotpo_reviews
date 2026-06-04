class SizeType {
  final int? id;
  final int categoryId;
  final String nameKey;
  final String? descriptionKey;
  final String? videoUrl;
  final String? videoLanguage;
  final bool hasCm;
  final bool hasInch;
  final int sortOrder;

  SizeType({
    this.id,
    required this.categoryId,
    required this.nameKey,
    this.descriptionKey,
    this.videoUrl,
    this.videoLanguage,
    this.hasCm = true,
    this.hasInch = true,
    this.sortOrder = 0,
  });

  Map<String, dynamic> toMap() => {
        'id': id,
        'category_id': categoryId,
        'name_key': nameKey,
        'description_key': descriptionKey,
        'video_url': videoUrl,
        'video_language': videoLanguage,
        'has_cm': hasCm ? 1 : 0,
        'has_inch': hasInch ? 1 : 0,
        'sort_order': sortOrder,
      };

  static SizeType fromMap(Map<String, dynamic> m) => SizeType(
        id: m['id'] as int?,
        categoryId: m['category_id'] as int,
        nameKey: m['name_key'] as String,
        descriptionKey: m['description_key'] as String?,
        videoUrl: m['video_url'] as String?,
        videoLanguage: m['video_language'] as String?,
        hasCm: m['has_cm'] == 1,
        hasInch: m['has_inch'] == 1,
        sortOrder: m['sort_order'] as int? ?? 0,
      );
}
