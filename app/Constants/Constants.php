<?php

namespace App\Constants;

class Constants
{
    const PAYMENT_METHODS = [
        'stripe',
        'paypal'
    ];
    const FEATURES =[
        'CHAT',
        'PROFILE_VISITORS',
        'CARES',
        'CHAT_NATIONALTIES',
        'CHAT_COUUNTRIES',
        'MANAGE_NOTIFICATIONS',
        'PREMIUM_SHOW'
    ];
    const ORDER_STATUSES = ['PENDING', 'COMPLETED'];
    const ADMIN_ROLE = 'admin';
    const SUPER_ADMIN_ROLE = 'super_admin';
    const USER_ROLE = 'user';

    const MALE_GENDER = 'MALE';
    const FEMALE_GENDER = 'FEMALE';

    const ONLINE_MINUTES = 1440 ; // to be change when the site has online users always .
    public static array $ADS_POSITIONS = [];

    public static function initializeAdsPositions()
    {
        self::$ADS_POSITIONS = [
            [
                'name' => 'profile',
                'display' => __('main.profile'),
                'dimensions' => '512px * 512px'
            ],
            [
                'name' => 'under_profile',
                'display' => __('main.under_profile'),
                'dimensions' => '512px * 512px'
            ],
            [
                'name' => 'user_popup',
                'display' => __('main.user_popup'),
                'dimensions' => '512px * 512px'
            ],
            [
                'name' => 'home',
                'display' => __('main.home'),
                'dimensions' => '512px * 512px'
            ],
            [
                'name' => 'quick_username_search',
                'display' => __('main.quick_username_search'),
                'dimensions' => '512px * 512px'
            ],
            [
                'name' => 'between_users',
                'display' => __('main.between_users'),
                'dimensions' => '512px * 512px'
            ],
            [
                'name' => 'blog',
                'display' => __('main.blog'),
                'dimensions' => '512px * 512px'
            ],
        ];
    }

    const CARED_NOTIFICATION_TYPE = 'CARED';
    const CARED_NOTIFICATION_STATE = '1';
    const IGNORED_NOTIFICATION_TYPE = 'IGNORED';
    const IGNORED_NOTIFICATION_STATE = '3';
    const UNDO_IGNORE_NOTIFICATION_TYPE = 'UNDO_IGNORE';
    const UNDO_IGNORE_NOTIFICATION_STATE = '4';
    const PROFILE_VISITING_NOTIFICATION_TYPE = 'PROFILE_VISITING';
    const PROFILE_VISITING_NOTIFICATION_STATE = '2';
    const NEW_MESSAGE_NOTIFICATION_TYPE = 'NEW_MESSAGE';
    const NEW_MESSAGE_NOTIFICATION_STATE = '5';
    const IMAGE_ACCESS_NOTIFICATION_TYPE = 'IMAGE_ACCESS';
    const IMAGE_ACCESS_NOTIFICATION_STATE = '6';

    const NEW_REPORT_NOTIFICATION_TYPE = 'NEW_REPORT';
    const NEW_REPORT_NOTIFICATION_STATE = '7';
    const NEW_REGISTRATION_NOTIFICATION_TYPE = 'NEW_REGISTRATION';
    const NEW_REGISTRATION_NOTIFICATION_STATE = '8';

    const GENERAL_SITE_VIEWS='GENERAL';
    const SITE_ADS_VIEWS='ADS_VIEW';
    const SITE_ADS_CLICKS='ADS_CLICK';
}
