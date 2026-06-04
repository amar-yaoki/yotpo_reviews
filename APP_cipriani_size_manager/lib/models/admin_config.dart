class AdminConfig {
  final int? id;
  final int sizeTypeId;
  final String language;
  final String? description;
  final String? videoUrl;
  final String? videoLanguage;

  AdminConfig({
    this.id,
    required this.sizeTypeId,
    required this.language,
    this.description,
    this.videoUrl,
    this.videoLanguage,
  });

  Map<String, dynamic> toMap() => {
        'id': id,
        'size_type_id': sizeTypeId,
        'language': language,
        'description': description,
        'video_url': videoUrl,
        'video_language': videoLanguage,
      };

  static AdminConfig fromMap(Map<String, dynamic> m) => AdminConfig(
        id: m['id'] as int?,
        sizeTypeId: m['size_type_id'] as int,
        language: m['language'] as String,
        description: m['description'] as String?,
        videoUrl: m['video_url'] as String?,
        videoLanguage: m['video_language'] as String?,
      );
}
