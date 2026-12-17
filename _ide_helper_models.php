<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $capacity_per_week
 * @property int $warning_threshold_percent
 * @property \Illuminate\Support\Carbon $effective_from
 * @property string|null $note
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereCapacityPerWeek($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereEffectiveFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CapacitySetting whereWarningThresholdPercent($value)
 */
	class CapacitySetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $message_id
 * @property string $file_path
 * @property string|null $original_name
 * @property string $mime_type
 * @property int $file_size
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ChatMessage $message
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereFileSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereMessageId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereMimeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereOriginalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatAttachment whereUpdatedAt($value)
 */
	class ChatAttachment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $chat_id
 * @property int $sender_id
 * @property string $message_type
 * @property string $body
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ChatAttachment> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\ProjectChat $chat
 * @property-read \App\Models\User|null $sender
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage whereChatId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage whereMessageType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage whereSenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatMessage whereUpdatedAt($value)
 */
	class ChatMessage extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $chat_id
 * @property int $user_id
 * @property string $participant_role
 * @property \Illuminate\Support\Carbon $joined_at
 * @property \Illuminate\Support\Carbon|null $left_at
 * @property \Illuminate\Support\Carbon|null $last_read_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ProjectChat $chat
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereChatId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereJoinedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereLastReadAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereLeftAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereParticipantRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ChatParticipant whereUserId($value)
 */
	class ChatParticipant extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $closure_type
 * @property string $code
 * @property string $label
 * @property int $sort_order
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereClosureType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ClosureReason whereUpdatedAt($value)
 */
	class ClosureReason extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $issued_by
 * @property string $type
 * @property \Illuminate\Support\Carbon $issued_at
 * @property \Illuminate\Support\Carbon|null $consumed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereConsumedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereIssuedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereIssuedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CredentialIssuance whereUserId($value)
 */
	class CredentialIssuance extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $user_id
 * @property string $phone
 * @property string|null $institution
 * @property string $status
 * @property string $lead_source
 * @property \Illuminate\Support\Carbon $registered_at
 * @property \Illuminate\Support\Carbon|null $converted_at
 * @property \Illuminate\Support\Carbon|null $returning_at
 * @property array<array-key, mixed>|null $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereConvertedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereInstitution($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereLeadSource($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereMeta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereRegisteredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereReturningAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerProfile whereUserId($value)
 */
	class CustomerProfile extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $customer_id
 * @property \Illuminate\Support\Carbon $last_order_at
 * @property int $frequency
 * @property numeric $monetary
 * @property int $r_score
 * @property int $f_score
 * @property int $m_score
 * @property string $segment
 * @property \Illuminate\Support\Carbon $calculated_at
 * @property-read \App\Models\User|null $customer
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereCalculatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereFScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereLastOrderAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereMScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereMonetary($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereRScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|CustomerRfmScore whereSegment($value)
 */
	class CustomerRfmScore extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $service_id
 * @property string|null $proficiency
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Service|null $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill whereProficiency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|DesignerSkill whereUserId($value)
 */
	class DesignerSkill extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $user_id
 * @property string $nip
 * @property bool $must_change_password
 * @property \Illuminate\Support\Carbon|null $password_changed_at
 * @property array<array-key, mixed>|null $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile whereMeta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile whereMustChangePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile wherePasswordChangedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InternalProfile whereUserId($value)
 */
	class InternalProfile extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $prefix
 * @property int $last_number
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence whereLastNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence wherePrefix($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|NipSequence whereUpdatedAt($value)
 */
	class NipSequence extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $order_code
 * @property int $customer_id
 * @property int $service_id
 * @property int $status_id
 * @property string $payment_status
 * @property int $created_by
 * @property string $created_via
 * @property int|null $reorder_from_id
 * @property string $title
 * @property string $description
 * @property \Illuminate\Support\Carbon $expected_deadline
 * @property numeric|null $budget_estimate
 * @property array<array-key, mixed>|null $extra_fields
 * @property string $contact_name
 * @property string $contact_phone
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\OrderClosure|null $closure
 * @property-read \App\Models\OrderConsultation|null $consultation
 * @property-read \App\Models\User|null $createdBy
 * @property-read \App\Models\User|null $customer
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PaymentTransaction> $payments
 * @property-read int|null $payments_count
 * @property-read \App\Models\OrderPricing|null $pricing
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderPricingHistory> $pricingHistories
 * @property-read int|null $pricing_histories_count
 * @property-read \App\Models\Project|null $project
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderReference> $references
 * @property-read int|null $references_count
 * @property-read \App\Models\Service|null $service
 * @property-read \App\Models\StatusDefinition $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\OrderStatusHistory> $statusHistories
 * @property-read int|null $status_histories_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereBudgetEstimate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereContactName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereContactPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCreatedVia($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereExpectedDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereExtraFields($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereOrderCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order wherePaymentStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereReorderFromId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Order whereUpdatedAt($value)
 */
	class Order extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property string $closure_type
 * @property int|null $reason_id
 * @property string $reason_note
 * @property int $closed_by
 * @property \Illuminate\Support\Carbon $closed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ClosureReason|null $reason
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereClosedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereClosedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereClosureType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereReasonId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereReasonNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderClosure whereUpdatedAt($value)
 */
	class OrderClosure extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property string|null $notes
 * @property string|null $revision_terms
 * @property int|null $noted_by
 * @property \Illuminate\Support\Carbon|null $locked_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereLockedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereNotedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereRevisionTerms($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderConsultation whereUpdatedAt($value)
 */
	class OrderConsultation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property numeric $final_price
 * @property string $dp_type
 * @property numeric $dp_value
 * @property numeric $dp_amount
 * @property int $set_by
 * @property \Illuminate\Support\Carbon $set_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereDpAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereDpType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereDpValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereFinalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereSetAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereSetBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricing whereUpdatedAt($value)
 */
	class OrderPricing extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property numeric|null $old_final_price
 * @property string|null $old_dp_type
 * @property numeric|null $old_dp_value
 * @property numeric $new_final_price
 * @property string $new_dp_type
 * @property numeric $new_dp_value
 * @property int $changed_by
 * @property \Illuminate\Support\Carbon $changed_at
 * @property-read \App\Models\User|null $changedBy
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereChangedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereChangedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereNewDpType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereNewDpValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereNewFinalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereOldDpType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereOldDpValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereOldFinalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderPricingHistory whereOrderId($value)
 */
	class OrderPricingHistory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property string $reference_type
 * @property string $url_or_path
 * @property string|null $original_name
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Order $order
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereFileSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereMimeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereOriginalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereReferenceType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderReference whereUrlOrPath($value)
 */
	class OrderReference extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property string|null $from_status
 * @property string $to_status
 * @property int|null $changed_by
 * @property string|null $note
 * @property \Illuminate\Support\Carbon $changed_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory whereChangedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory whereChangedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory whereFromStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|OrderStatusHistory whereToStatus($value)
 */
	class OrderStatusHistory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $transaction_id
 * @property string $file_path
 * @property string|null $original_name
 * @property string $mime_type
 * @property int $file_size
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereFileSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereMimeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereOriginalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereTransactionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentProof whereUpdatedAt($value)
 */
	class PaymentProof extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property int $customer_id
 * @property string $payment_type
 * @property numeric $amount
 * @property \Illuminate\Support\Carbon $paid_at
 * @property string $method
 * @property int $recorded_by
 * @property string $status
 * @property string|null $cancel_reason
 * @property \Illuminate\Support\Carbon|null $cancelled_at
 * @property int|null $cancelled_by
 * @property int|null $replaces_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Order $order
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PaymentProof> $proofs
 * @property-read int|null $proofs_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereCancelReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereCancelledAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereCancelledBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereMethod($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction wherePaymentType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereRecordedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereReplacesId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PaymentTransaction whereUpdatedAt($value)
 */
	class PaymentTransaction extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $code
 * @property string $label
 * @property int $sort_order
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareParty whereUpdatedAt($value)
 */
	class ProfitShareParty extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $label
 * @property \Illuminate\Support\Carbon $effective_from
 * @property bool $is_active
 * @property numeric|null $operating_cash_percent
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProfitShareSchemeItem> $items
 * @property-read int|null $items_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereEffectiveFrom($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereOperatingCashPercent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareScheme whereUpdatedAt($value)
 */
	class ProfitShareScheme extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $scheme_id
 * @property int $party_id
 * @property numeric $percent
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ProfitShareParty $party
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem wherePartyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem wherePercent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem whereSchemeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProfitShareSchemeItem whereUpdatedAt($value)
 */
	class ProfitShareSchemeItem extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $progress_update_id
 * @property string $attachment_type
 * @property string $url_or_path
 * @property string|null $original_name
 * @property string|null $mime_type
 * @property int|null $file_size
 * @property bool $is_final_result
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \App\Models\ProjectProgressUpdate $progressUpdate
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereAttachmentType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereFileSize($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereIsFinalResult($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereMimeType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereOriginalName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereProgressUpdateId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProgressAttachment whereUrlOrPath($value)
 */
	class ProgressAttachment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $order_id
 * @property int $status_id
 * @property int|null $designer_id
 * @property \Illuminate\Support\Carbon $deadline
 * @property int $progress_percentage
 * @property \Illuminate\Support\Carbon|null $started_at
 * @property \Illuminate\Support\Carbon|null $completed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectAssignment> $assignments
 * @property-read int|null $assignments_count
 * @property-read \App\Models\ProjectChat|null $chat
 * @property-read \App\Models\User|null $designer
 * @property-read \App\Models\Order $order
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectProgressUpdate> $progressUpdates
 * @property-read int|null $progress_updates_count
 * @property-read \App\Models\ProjectRating|null $rating
 * @property-read \App\Models\ProjectSettlement|null $settlement
 * @property-read \App\Models\StatusDefinition $status
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectStatusHistory> $statusHistories
 * @property-read int|null $status_histories_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereCompletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereDeadline($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereDesignerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereOrderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereProgressPercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereStatusId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereUpdatedAt($value)
 */
	class Project extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $project_id
 * @property int $designer_id
 * @property int $assigned_by
 * @property string $assignment_type
 * @property bool $is_current
 * @property \Illuminate\Support\Carbon $assigned_at
 * @property \Illuminate\Support\Carbon|null $ended_at
 * @property string|null $note
 * @property-read \App\Models\User|null $designer
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereAssignedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereAssignedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereAssignmentType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereDesignerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereEndedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereIsCurrent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectAssignment whereProjectId($value)
 */
	class ProjectAssignment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $project_id
 * @property \Illuminate\Support\Carbon $opened_at
 * @property \Illuminate\Support\Carbon|null $closed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ChatMessage> $messages
 * @property-read int|null $messages_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ChatParticipant> $participants
 * @property-read int|null $participants_count
 * @property-read \App\Models\Project $project
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat whereClosedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat whereOpenedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectChat whereUpdatedAt($value)
 */
	class ProjectChat extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $project_id
 * @property int $updated_by
 * @property string $stage
 * @property int $percentage
 * @property string|null $note
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProgressAttachment> $attachments
 * @property-read int|null $attachments_count
 * @property-read \App\Models\Project $project
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate wherePercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate whereStage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectProgressUpdate whereUpdatedBy($value)
 */
	class ProjectProgressUpdate extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $project_id
 * @property int $customer_id
 * @property int $rating
 * @property string|null $review
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \App\Models\User|null $customer
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectRating whereReview($value)
 */
	class ProjectRating extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $project_id
 * @property int $scheme_id
 * @property numeric $gross_revenue
 * @property numeric $direct_cost_total
 * @property numeric $net_revenue
 * @property numeric $rounding_diff
 * @property \Illuminate\Support\Carbon $calculated_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Project $project
 * @property-read \App\Models\ProfitShareScheme $scheme
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectSettlementShare> $shares
 * @property-read int|null $shares_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereCalculatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereDirectCostTotal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereGrossRevenue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereNetRevenue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereRoundingDiff($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereSchemeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlement whereUpdatedAt($value)
 */
	class ProjectSettlement extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $settlement_id
 * @property int $party_id
 * @property int|null $recipient_user_id
 * @property numeric $percent
 * @property numeric $amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\ProfitShareParty $party
 * @property-read \App\Models\User|null $recipient
 * @property-read \App\Models\ProjectSettlement $settlement
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare whereAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare wherePartyId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare wherePercent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare whereRecipientUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare whereSettlementId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectSettlementShare whereUpdatedAt($value)
 */
	class ProjectSettlementShare extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $project_id
 * @property string|null $from_status
 * @property string $to_status
 * @property int|null $changed_by
 * @property string|null $note
 * @property \Illuminate\Support\Carbon $changed_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory whereChangedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory whereChangedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory whereFromStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory whereNote($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectStatusHistory whereToStatus($value)
 */
	class ProjectStatusHistory extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $customer_id
 * @property int $template_id
 * @property string $segment
 * @property int $sent_by
 * @property \Illuminate\Support\Carbon $sent_at
 * @property-read \App\Models\User|null $customer
 * @property-read \App\Models\User|null $sender
 * @property-read \App\Models\PromoTemplate $template
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend whereCustomerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend whereSegment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend whereSentAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend whereSentBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoSend whereTemplateId($value)
 */
	class PromoSend extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $title
 * @property string $body
 * @property string $poster_path
 * @property int $created_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\User|null $creator
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\PromoSend> $sends
 * @property-read int|null $sends_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate whereBody($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate wherePosterPath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|PromoTemplate withoutTrashed()
 */
	class PromoTemplate extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $evaluation_months
 * @property array<array-key, mixed> $recency_limits
 * @property array<array-key, mixed> $frequency_limits
 * @property array<array-key, mixed> $monetary_limits
 * @property int $promo_repeat_days
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $updatedBy
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereEvaluationMonths($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereFrequencyLimits($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereMonetaryLimits($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting wherePromoRepeatDays($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereRecencyLimits($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|RfmSetting whereUpdatedBy($value)
 */
	class RfmSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $guard_name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereGuardName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role withoutPermission($permissions)
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $short_description
 * @property string|null $description
 * @property array<array-key, mixed>|null $workflow_steps
 * @property array<array-key, mixed>|null $extra_field_schema
 * @property string|null $image_path
 * @property bool $is_active
 * @property int $sort_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereExtraFieldSchema($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereImagePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereShortDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service whereWorkflowSteps($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Service withoutTrashed()
 */
	class Service extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $scope
 * @property string $code
 * @property string $label
 * @property string $customer_label
 * @property int $sort_order
 * @property array<array-key, mixed>|null $allowed_next
 * @property bool $is_final
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Order> $orders
 * @property-read int|null $orders_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereAllowedNext($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereCode($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereCustomerLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereIsFinal($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereLabel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereScope($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereSortOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|StatusDefinition whereUpdatedAt($value)
 */
	class StatusDefinition extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $setting_key
 * @property string|null $setting_value
 * @property string $value_type
 * @property string|null $description
 * @property int|null $updated_by
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereSettingKey($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereSettingValue($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereUpdatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SystemSetting whereValueType($value)
 */
	class SystemSetting extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $user_type
 * @property string $name
 * @property string|null $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property int|null $created_by
 * @property array<array-key, mixed>|null $meta
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\CredentialIssuance> $credentialIssuances
 * @property-read int|null $credential_issuances_count
 * @property-read \App\Models\CustomerProfile|null $customerProfile
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\DesignerSkill> $designerSkills
 * @property-read int|null $designer_skills_count
 * @property-read \App\Models\InternalProfile|null $internalProfile
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project> $projects
 * @property-read int|null $projects_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $teams
 * @property-read int|null $teams_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User onlyTrashed()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, ?string $guard = null, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User team($teams, bool $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLastLoginAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereMeta($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUserType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withTrashed(bool $withTrashed = true)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, ?string $guard = null)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTeam($teams)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutTrashed()
 */
	class User extends \Eloquent {}
}

