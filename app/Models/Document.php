<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'uploaded_by',
        'name',
        'original_filename',
        'file_path',
        'file_type',
        'file_size',
        'mime_type',
        'requires_action',
        'specific_investor_id',
        'description',
        'status',
        'entrepreneur_signed_at',
        'investor_signed_at',
        'admin_signed_at',
        'entrepreneur_signed_path',
        'investor_signed_path',
        'admin_signed_path',
        'final_signed_path',
        'completed_at',
        'current_version_path',
        'last_uploaded_by',
        'last_upload_description',
        'admin_feedback',
        'feedback_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'requires_action' => 'boolean',
            'entrepreneur_signed_at' => 'datetime',
            'investor_signed_at' => 'datetime',
            'admin_signed_at' => 'datetime',
            'completed_at' => 'datetime',
            'feedback_sent_at' => 'datetime',
        ];
    }

    /**
     * Get the company that owns the document
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the user who uploaded the document
     */
    public function uploadedBy()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the specific investor for this document (if any)
     */
    public function specificInvestor()
    {
        return $this->belongsTo(User::class, 'specific_investor_id');
    }

    /**
     * Get the user who last uploaded a version of this document
     */
    public function lastUploadedBy()
    {
        return $this->belongsTo(User::class, 'last_uploaded_by');
    }

    /**
     * Get the file URL
     */
    public function getFileUrlAttribute()
    {
        return Storage::url($this->file_path);
    }

    /**
     * Get the investor signed file URL
     */
    public function getInvestorSignedUrlAttribute()
    {
        return $this->investor_signed_path ? Storage::url($this->investor_signed_path) : null;
    }

    /**
     * Get the entrepreneur signed file URL
     */
    public function getEntrepreneurSignedUrlAttribute()
    {
        return $this->entrepreneur_signed_path ? Storage::url($this->entrepreneur_signed_path) : null;
    }

    /**
     * Get the admin signed file URL
     */
    public function getAdminSignedUrlAttribute()
    {
        return $this->admin_signed_path ? Storage::url($this->admin_signed_path) : null;
    }

    /**
     * Get the final signed file URL
     */
    public function getFinalSignedUrlAttribute()
    {
        return $this->final_signed_path ? Storage::url($this->final_signed_path) : null;
    }

    /**
     * Get the current version file URL (most recent upload)
     */
    public function getCurrentVersionUrlAttribute()
    {
        return $this->current_version_path ? Storage::url($this->current_version_path) : $this->file_url;
    }

 /**
     * Check if document is fully signed
     */
    public function isFullySigned()
    {
        if (!$this->requires_action) {
            return true;
        }

        $requiredSignatures = ['entrepreneur_signed_at'];
        
        if ($this->specific_investor_id) {
            $requiredSignatures[] = 'investor_signed_at';
        }
        
        $requiredSignatures[] = 'admin_signed_at';

        foreach ($requiredSignatures as $signature) {
            if (!$this->$signature) {
                return false;
            }
        }

        return true;
    }

    /**
     * Get next required signer
     */
    public function getNextRequiredSigner()
    {
        if (!$this->requires_action) {
            return null;
        }

        if (!$this->entrepreneur_signed_at) {
            return 'entrepreneur';
        }

        if ($this->specific_investor_id && !$this->investor_signed_at) {
            return 'investor';
        }

        if (!$this->admin_signed_at) {
            return 'admin';
        }

        return null;
    }

    /**
     * Get formatted file size
     */
    public function getFormattedFileSizeAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }
}
