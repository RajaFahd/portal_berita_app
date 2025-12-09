class UserProfile {
  final int? id;
  final String? firebaseUid;
  final String name;
  final String? email;
  final String? bio;
  final String? photo;
  final DateTime? createdAt;
  final DateTime? updatedAt;

  UserProfile({
    this.id,
    this.firebaseUid,
    required this.name,
    this.email,
    this.bio,
    this.photo,
    this.createdAt,
    this.updatedAt,
  });

  factory UserProfile.fromJson(Map<String, dynamic> json) {
    return UserProfile(
      id: json['id'],
      firebaseUid: json['firebase_uid'],
      name: json['name'] ?? 'User',
      email: json['email'],
      bio: json['bio'],
      photo: json['photo'],
      createdAt: json['created_at'] != null 
          ? DateTime.parse(json['created_at']) 
          : null,
      updatedAt: json['updated_at'] != null 
          ? DateTime.parse(json['updated_at']) 
          : null,
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'firebase_uid': firebaseUid,
      'name': name,
      'email': email,
      'bio': bio,
      'photo': photo,
    };
  }

  UserProfile copyWith({
    int? id,
    String? firebaseUid,
    String? name,
    String? email,
    String? bio,
    String? photo,
    DateTime? createdAt,
    DateTime? updatedAt,
  }) {
    return UserProfile(
      id: id ?? this.id,
      firebaseUid: firebaseUid ?? this.firebaseUid,
      name: name ?? this.name,
      email: email ?? this.email,
      bio: bio ?? this.bio,
      photo: photo ?? this.photo,
      createdAt: createdAt ?? this.createdAt,
      updatedAt: updatedAt ?? this.updatedAt,
    );
  }
}
