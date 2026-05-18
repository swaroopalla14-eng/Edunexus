<?php
namespace App\Models;

use MongoDB\BSON\ObjectId;

class User {
    public ?ObjectId $id = null;
    public ?ObjectId $institution_id = null;
    public string $name;
    public string $email;
    public string $passwordHash;
    public array $role = [];
    public ?array $permissions = null;
    public string $department = 'None';
    public array $faceEmbedding = [];
    public ?string $profilePhoto = null;
    public ?string $phone = null;
    public bool $isActive = true;
    public ?\MongoDB\BSON\UTCDateTime $lastLogin = null;
    public ?string $twoFactorSecret = null;
    public array $refreshTokens = [];
    public ?\MongoDB\BSON\UTCDateTime $createdAt = null;
    public ?\MongoDB\BSON\UTCDateTime $updatedAt = null;

    /**
     * Map data array from MongoDB document to this class
     */
    public static function fromDocument(array|object $document): self {
        $user = new self();
        $doc = (array)$document;

        $user->id = $doc['_id'] ?? null;
        $user->institution_id = $doc['institution_id'] ?? null;
        $user->name = $doc['name'] ?? '';
        $user->email = $doc['email'] ?? '';
        $user->passwordHash = $doc['passwordHash'] ?? '';
        $user->role = (array)($doc['role'] ?? []);
        $user->permissions = $doc['permissions'] ?? null; // Can be casted to array if needed
        $user->department = $doc['department'] ?? 'None';
        $user->faceEmbedding = (array)($doc['faceEmbedding'] ?? []);
        $user->profilePhoto = $doc['profilePhoto'] ?? null;
        $user->phone = $doc['phone'] ?? null;
        $user->isActive = $doc['isActive'] ?? true;
        
        $user->lastLogin = $doc['lastLogin'] ?? null;
        $user->twoFactorSecret = $doc['twoFactorSecret'] ?? null;
        $user->refreshTokens = (array)($doc['refreshTokens'] ?? []);
        
        $user->createdAt = $doc['createdAt'] ?? null;
        $user->updatedAt = $doc['updatedAt'] ?? null;

        return $user;
    }

    /**
     * Convert this object to a savable MongoDB document array
     */
    public function toDocument(): array {
        $doc = [
            'institution_id' => $this->institution_id,
            'name' => $this->name,
            'email' => strtolower($this->email),
            'passwordHash' => $this->passwordHash,
            'role' => $this->role,
            'permissions' => $this->permissions,
            'department' => $this->department,
            'faceEmbedding' => $this->faceEmbedding,
            'profilePhoto' => $this->profilePhoto,
            'phone' => $this->phone,
            'isActive' => $this->isActive,
            'lastLogin' => $this->lastLogin,
            'twoFactorSecret' => $this->twoFactorSecret,
            'refreshTokens' => $this->refreshTokens,
            'createdAt' => $this->createdAt ?? new \MongoDB\BSON\UTCDateTime(),
            'updatedAt' => new \MongoDB\BSON\UTCDateTime(),
        ];

        if ($this->id !== null) {
            $doc['_id'] = $this->id;
        }

        return $doc;
    }
}
