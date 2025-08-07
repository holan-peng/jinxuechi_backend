<?php

return [
    [
        "name" => "交易管理",
        "children" => [
            ["name" => "我的订单", "url" => url("ucenter/order"), "active" => ["order", "order_detail","order_evaluate","order_express","order_refund"]],
            ["name" => "我的积分", "url" => url("ucenter/point"), "active" => ["point"]]
        ]
    ],
    [
        "name" => "应用",
        "children" => [
            ["name" => "优惠劵", "url" => url("ucenter/coupon"), "active" => ["coupon"]],
            ["name" => "收藏列表", "url" => url("ucenter/collect"), "active" => ["collect"]],
            ["name" => "商品咨询", "url" => url("ucenter/consult"), "active" => ["consult", "consult_detail"]],
            ["name" => "举报列表", "url" => url("ucenter/report"), "active" => ["report", "report_detail"]],
            ["name" => "我的建议", "url" => url("ucenter/suggest"), "active" => ["suggest", "suggest_detail"]]
        ]
    ],
    [
        "name" => "账户资金",
        "children" => [
            ["name" => "交易记录", "url" => url("ucenter/record_log"), "active" => ["record_log"]],
            ["name" => "在线充值", "url" => url("ucenter/recharge"), "active" => ["recharge"]]
        ]
    ],
    [
        "name" => "基本资料",
        "children" => [
            ["name" => "地址管理", "url" => url("ucenter/address"), "active" => ["address"]],
            ["name" => "个人资料", "url" => url("ucenter/info"), "active" => ["info"]],
            ["name" => "修改密码", "url" => url("ucenter/password"), "active" => ["password"]]
        ]
    ],
    [
        "name" => "分销管理",
        "children" => [
            ["name" => "推广方式", "url" => url("ucenter/promotion_type"), "active" => ["promotion_type"]],
            ["name" => "推广统计", "url" => url("ucenter/promotion_list"), "active" => ["promotion_list"]],
            ["name" => "订单统计", "url" => url("ucenter/promotion_order"), "active" => ["promotion_order"]],
            ["name" => "佣金明细", "url" => url("ucenter/commission"), "active" => ["commission"]],
            ["name" => "佣金结算", "url" => url("ucenter/settlement"), "active" => ["settlement"]],
            ["name" => "提现记录", "url" => url("ucenter/cashrecord"), "active" => ["cashrecord"]],
        ]
    ]
];