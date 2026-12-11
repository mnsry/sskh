<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'user_id',
    'name',
    'mobile',
    'is_active',
    'last_active_at',
    'password',
])]
#[Hidden([
    'password',
    'remember_token',
    'firebase_token',
])]
class User extends Authenticatable
{
    use Notifiable,HasRoles, SoftDeletes;

    public function parent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(User::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'last_active_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function permissionKeys(): array
    {
        return $this->getAllPermissions()->pluck('name')->values()->all();
    }

    public function fcmTokens(): HasMany
    {
        return $this->hasMany(\App\Models\FcmToken::class);
    }

    // CRM
    public function customer(): HasOne { return $this->hasOne(\App\Models\CRM\Customer::class, 'user_id'); }
    public function contacts(): HasMany { return $this->hasMany(\App\Models\CRM\Contact::class, 'user_id'); }
    public function assignedLeads(): HasMany { return $this->hasMany(\App\Models\CRM\Lead::class, 'assigned_to'); }
    public function createdLeads(): HasMany { return $this->hasMany(\App\Models\CRM\Lead::class, 'created_by'); }
    public function interactions(): HasMany { return $this->hasMany(\App\Models\CRM\Interaction::class, 'user_id'); }
    public function assignedFollowUps(): HasMany { return $this->hasMany(\App\Models\CRM\FollowUp::class, 'assigned_to'); }
    public function createdFollowUps(): HasMany { return $this->hasMany(\App\Models\CRM\FollowUp::class, 'created_by'); }
    public function notes(): HasMany { return $this->hasMany(\App\Models\CRM\Note::class, 'user_id'); }
    public function submittedCustomerFeedback(): HasMany { return $this->hasMany(\App\Models\Support\CustomerFeedback::class, 'submitted_by'); }
    public function submittedCustomerSatisfactions(): HasMany { return $this->hasMany(\App\Models\Support\CustomerSatisfaction::class, 'submitted_by'); }

    // Project requests
    public function reviewedProjectRequests(): HasMany { return $this->hasMany(\App\Models\ProjectRequests\ProjectRequest::class, 'reviewed_by'); }
    public function createdProjectRequests(): HasMany { return $this->hasMany(\App\Models\ProjectRequests\ProjectRequest::class, 'created_by'); }
    public function answeredRequestAnswers(): HasMany { return $this->hasMany(\App\Models\ProjectRequests\RequestAnswer::class, 'answered_by'); }
    public function uploadedRequestAttachments(): HasMany { return $this->hasMany(\App\Models\ProjectRequests\RequestAttachment::class, 'uploaded_by'); }
    public function verifiedProjectRequirements(): HasMany { return $this->hasMany(\App\Models\ProjectRequests\ProjectRequirement::class, 'verified_by'); }

    // Sales
    public function createdEstimates(): HasMany { return $this->hasMany(\App\Models\Sales\Estimate::class, 'created_by'); }
    public function approvedEstimates(): HasMany { return $this->hasMany(\App\Models\Sales\Estimate::class, 'approved_by'); }
    public function createdQuotations(): HasMany { return $this->hasMany(\App\Models\Sales\Quotation::class, 'created_by'); }
    public function createdContracts(): HasMany { return $this->hasMany(\App\Models\Sales\Contract::class, 'created_by'); }

    // Projects
    public function managedProjects(): HasMany { return $this->hasMany(\App\Models\Project\Project::class, 'manager_id'); }
    public function createdProjects(): HasMany { return $this->hasMany(\App\Models\Project\Project::class, 'created_by'); }
    public function createdProjectTasks(): HasMany { return $this->hasMany(\App\Models\Project\ProjectTask::class, 'created_by'); }
    public function taskAssignments(): HasMany { return $this->hasMany(\App\Models\Project\TaskAssignment::class, 'user_id'); }
    public function taskAssignmentsMade(): HasMany { return $this->hasMany(\App\Models\Project\TaskAssignment::class, 'assigned_by'); }
    public function createdProjectMilestones(): HasMany { return $this->hasMany(\App\Models\Project\ProjectMilestone::class, 'created_by'); }
    public function createdProjectReports(): HasMany { return $this->hasMany(\App\Models\Project\ProjectReport::class, 'created_by'); }
    public function assignedProjectIssues(): HasMany { return $this->hasMany(\App\Models\Project\ProjectIssue::class, 'assigned_to'); }
    public function createdProjectIssues(): HasMany { return $this->hasMany(\App\Models\Project\ProjectIssue::class, 'created_by'); }
    public function uploadedProjectDocuments(): HasMany { return $this->hasMany(\App\Models\Project\ProjectDocument::class, 'uploaded_by'); }
    public function uploadedProjectPhotos(): HasMany { return $this->hasMany(\App\Models\Project\ProjectPhoto::class, 'uploaded_by'); }
    public function uploadedDrawings(): HasMany { return $this->hasMany(\App\Models\Project\Drawing::class, 'uploaded_by'); }

    // Technical
    public function testedCommissioningTests(): HasMany { return $this->hasMany(\App\Models\Technical\CommissioningTest::class, 'tested_by'); }
    public function approvedCommissioningTests(): HasMany { return $this->hasMany(\App\Models\Technical\CommissioningTest::class, 'approved_by'); }
    public function uploadedTechnicalDocuments(): HasMany { return $this->hasMany(\App\Models\Technical\TechnicalDocument::class, 'uploaded_by'); }
    public function uploadedPlcPrograms(): HasMany { return $this->hasMany(\App\Models\Technical\PlcProgram::class, 'uploaded_by'); }
    public function uploadedHmiPrograms(): HasMany { return $this->hasMany(\App\Models\Technical\HmiProgram::class, 'uploaded_by'); }
    public function uploadedScadaProjects(): HasMany { return $this->hasMany(\App\Models\Technical\ScadaProject::class, 'uploaded_by'); }

    // Support and maintenance
    public function performedMaintenanceRecords(): HasMany { return $this->hasMany(\App\Models\Support\MaintenanceRecord::class, 'performed_by'); }
    public function createdMaintenanceRecords(): HasMany { return $this->hasMany(\App\Models\Support\MaintenanceRecord::class, 'created_by'); }
    public function assignedSupportTickets(): HasMany { return $this->hasMany(\App\Models\Support\SupportTicket::class, 'assigned_to'); }
    public function ticketMessages(): HasMany { return $this->hasMany(\App\Models\Support\TicketMessage::class, 'user_id'); }
    public function performedServiceVisits(): HasMany { return $this->hasMany(\App\Models\Support\ServiceVisit::class, 'performed_by'); }
    public function createdMaintenancePlans(): HasMany { return $this->hasMany(\App\Models\Support\MaintenancePlan::class, 'created_by'); }
    public function assignedMaintenanceSchedules(): HasMany { return $this->hasMany(\App\Models\Support\MaintenanceSchedule::class, 'assigned_to'); }
    public function uploadedWarranties(): HasMany { return $this->hasMany(\App\Models\Support\Warranty::class, 'uploaded_by'); }

    // Inventory
    public function createdInventoryTransactions(): HasMany { return $this->hasMany(\App\Models\Inventory\InventoryTransaction::class, 'created_by'); }
    public function requestedPurchaseRequests(): HasMany { return $this->hasMany(\App\Models\Inventory\PurchaseRequest::class, 'requested_by'); }
    public function approvedPurchaseRequests(): HasMany { return $this->hasMany(\App\Models\Inventory\PurchaseRequest::class, 'approved_by'); }
    public function createdPurchaseOrders(): HasMany { return $this->hasMany(\App\Models\Inventory\PurchaseOrder::class, 'created_by'); }
    public function receivedGoodsReceipts(): HasMany { return $this->hasMany(\App\Models\Inventory\GoodsReceipt::class, 'received_by'); }

    // Finance
    public function createdPayments(): HasMany { return $this->hasMany(\App\Models\Finance\Payment::class, 'created_by'); }
    public function createdExpenses(): HasMany { return $this->hasMany(\App\Models\Finance\Expense::class, 'created_by'); }
    public function createdAccountTransactions(): HasMany { return $this->hasMany(\App\Models\Finance\AccountTransaction::class, 'created_by'); }
    public function createdInvoices(): HasMany { return $this->hasMany(\App\Models\Finance\Invoice::class, 'created_by'); }

    // Marketing
    public function createdContents(): HasMany { return $this->hasMany(\App\Models\Marketing\Content::class, 'created_by'); }
    public function createdCampaigns(): HasMany { return $this->hasMany(\App\Models\Marketing\Campaign::class, 'created_by'); }
    public function publishedContentPublications(): HasMany { return $this->hasMany(\App\Models\Marketing\ContentPublication::class, 'published_by'); }

    // Analytics
    public function createdAnalysisRuns(): HasMany { return $this->hasMany(\App\Models\Analytics\AnalysisRun::class, 'created_by'); }
    public function decisionLogs(): HasMany { return $this->hasMany(\App\Models\Analytics\DecisionLog::class, 'decided_by'); }
    public function dashboards(): HasMany { return $this->hasMany(\App\Models\Analytics\Dashboard::class, 'user_id'); }

}
