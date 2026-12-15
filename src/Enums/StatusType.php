<?php

namespace Xgrz\InPost\Enums;

enum StatusType: string
{
    case ADOPTED_AT_SORTING_CENTER = 'adopted_at_sorting_center';
    case ADOPTED_AT_SOURCE_BRANCH = 'adopted_at_source_branch';
    case ADOPTED_AT_TARGET_BRANCH = 'adopted_at_target_branch';
    case AVIZO = 'avizo';
    case CANCELED = 'canceled';
    case CANCELED_REDIRECT_TO_BOX = 'canceled_redirect_to_box';
    case CLAIMED = 'claimed';
    case COLLECTED_FROM_SENDER = 'collected_from_sender';
    case CONFIRMED = 'confirmed';
    case DELAY_IN_DELIVERY = 'delay_in_delivery';
    case DELIVERED = 'delivered';
    case DISPATCHED_BY_SENDER = 'dispatched_by_sender';
    case DISPATCHED_BY_SENDER_TO_POK = 'dispatched_by_sender_to_pok';
    case OTHER = 'other';
    case OUT_FOR_DELIVERY = 'out_for_delivery';
    case OUT_FOR_DELIVERY_TO_ADDRESS = 'out_for_delivery_to_address';
    case OVERSIZED = 'oversized';
    case PICKUP_REMINDER_SENT = 'pickup_reminder_sent';
    case PICKUP_REMINDER_SENT_ADDRESS = 'pickup_reminder_sent_address';
    case PICKUP_TIME_EXPIRED = 'pickup_time_expired';
    case READDRESSED = 'readdressed';
    case READY_TO_PICKUP = 'ready_to_pickup';
    case READY_TO_PICKUP_FROM_BRANCH = 'ready_to_pickup_from_branch';
    case READY_TO_PICKUP_FROM_POK = 'ready_to_pickup_from_pok';
    case READY_TO_PICKUP_FROM_POK_REGISTERED = 'ready_to_pickup_from_pok_registered';
    case REDIRECT_TO_BOX = 'redirect_to_box';
    case REJECTED_BY_RECEIVER = 'rejected_by_receiver';
    case RETURNED_TO_SENDER = 'returned_to_sender';
    case RETURN_PICKUP_CONFIRMATION_TO_SENDER = 'return_pickup_confirmation_to_sender';
    case SENT_FROM_SORTING_CENTER = 'sent_from_sorting_center';
    case SENT_FROM_SOURCE_BRANCH = 'sent_from_source_branch';
    case TAKEN_BY_COURIER = 'taken_by_courier';
    case TAKEN_BY_COURIER_FROM_POK = 'taken_by_courier_from_pok';
    case UNDELIVERED = 'undelivered';
    case UNDELIVERED_COD_CASH_RECEIVER = 'undelivered_cod_cash_receiver';
    case UNDELIVERED_INCOMPLETE_ADDRESS = 'undelivered_incomplete_address';
    case UNDELIVERED_LACK_OF_ACCESS_LETTERBOX = 'undelivered_lack_of_access_letterbox';
    case UNDELIVERED_NO_MAILBOX = 'undelivered_no_mailbox';
    case UNDELIVERED_NOT_LIVE_ADDRESS = 'undelivered_not_live_address';
    case UNDELIVERED_UNKNOWN_RECEIVER = 'undelivered_unknown_receiver';
    case UNDELIVERED_WRONG_ADDRESS = 'undelivered_wrong_address';

    case UNKNOWN = 'unknown';

    public function isDelivered(): bool
    {
        return $this === self::DELIVERED;
    }

    public function isSent(): bool
    {
        return match ($this) {
            self::TAKEN_BY_COURIER,
            self::COLLECTED_FROM_SENDER,
            self::TAKEN_BY_COURIER_FROM_POK => true,
            default => false,
        };
    }

    public function eventType(): string
    {
        return match ($this) {
            self::DELIVERED,
            self::RETURN_PICKUP_CONFIRMATION_TO_SENDER => 'success',

            self::CANCELED,
            self::CANCELED_REDIRECT_TO_BOX,
            self::CLAIMED,
            self::PICKUP_TIME_EXPIRED,
            self::REJECTED_BY_RECEIVER,
            self::RETURNED_TO_SENDER,
            self::UNDELIVERED,
            self::UNDELIVERED_COD_CASH_RECEIVER,
            self::UNDELIVERED_INCOMPLETE_ADDRESS,
            self::UNDELIVERED_LACK_OF_ACCESS_LETTERBOX,
            self::UNDELIVERED_NO_MAILBOX,
            self::UNDELIVERED_NOT_LIVE_ADDRESS,
            self::UNDELIVERED_UNKNOWN_RECEIVER,
            self::UNDELIVERED_WRONG_ADDRESS => 'danger',

            self::AVIZO,
            self::DELAY_IN_DELIVERY,
            self::PICKUP_REMINDER_SENT,
            self::PICKUP_REMINDER_SENT_ADDRESS,
            self::READY_TO_PICKUP,
            self::READY_TO_PICKUP_FROM_BRANCH,
            self::READY_TO_PICKUP_FROM_POK,
            self::READY_TO_PICKUP_FROM_POK_REGISTERED => 'warning',

            self::CONFIRMED => 'gray',
            default => 'info',
        };
    }

    public function getLabel(): string
    {
        return __('inpost::status.' . $this->value);
    }

    public static function fromStatus(string $status): StatusType
    {
        return StatusType::tryFrom(str($status)->lower()->toString()) ?? StatusType::UNKNOWN;
    }
}
