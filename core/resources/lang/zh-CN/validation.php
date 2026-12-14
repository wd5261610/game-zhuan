<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
     */

    'accepted'             => ':attribute 必须接受。',
    'active_url'           => ':attribute 不是一个有效的网址。',
    'after'                => ':attribute 必须是 :date 之后的日期。',
    'after_or_equal'       => ':attribute 必须是 :date 当天或之后的日期。',
    'alpha'                => ':attribute 只能由字母组成。',
    'alpha_dash'           => ':attribute 只能由字母、数字、短划线和下划线组成。',
    'alpha_num'            => ':attribute 只能由字母和数字组成。',
    'array'                => ':attribute 必须是一个数组。',
    'before'               => ':attribute 必须是 :date 之前的日期。',
    'before_or_equal'      => ':attribute 必须是 :date 当天或之前的日期。',
    'between'              => [
        'numeric' => ':attribute 必须介于 :min 到 :max 之间。',
        'file'    => ':attribute 必须介于 :min 到 :max KB 之间。',
        'string'  => ':attribute 必须介于 :min 到 :max 个字符之间。',
        'array'   => ':attribute 必须包含 :min 到 :max 个项目。',
    ],
    'boolean'              => ':attribute 字段必须为 true 或 false。',
    'confirmed'            => ':attribute 两次输入不一致。',
    'date'                 => ':attribute 不是一个有效的日期。',
    'date_equals'          => ':attribute 必须等于 :date。',
    'date_format'          => ':attribute 的格式必须为 :format。',
    'different'            => ':attribute 和 :other 必须不同。',
    'digits'               => ':attribute 必须是 :digits 位数字。',
    'digits_between'       => ':attribute 必须是介于 :min 到 :max 位的数字。',
    'dimensions'           => ':attribute 图片尺寸无效。',
    'distinct'             => ':attribute 字段有重复的值。',
    'email'                => ':attribute 必须是一个有效的邮箱地址。',
    'ends_with'            => ':attribute 必须以以下之一结尾：:values。',
    'exists'               => '所选中的 :attribute 无效。',
    'file'                 => ':attribute 必须是一个文件。',
    'filled'               => ':attribute 字段不能为空。',
    'gt'                   => [
        'numeric' => ':attribute 必须大于 :value。',
        'file'    => ':attribute 必须大于 :value KB。',
        'string'  => ':attribute 必须大于 :value 个字符。',
        'array'   => ':attribute 必须多于 :value 个项目。',
    ],
    'gte'                  => [
        'numeric' => ':attribute 必须大于或等于 :value。',
        'file'    => ':attribute 必须大于或等于 :value KB。',
        'string'  => ':attribute 必须大于或等于 :value 个字符。',
        'array'   => ':attribute 必须至少有 :value 个项目。',
    ],
    'image'                => ':attribute 必须是一张图片。',
    'in'                   => '所选中的 :attribute 无效。',
    'in_array'             => ':attribute 字段在 :other 中不存在。',
    'integer'              => ':attribute 必须是一个整数。',
    'ip'                   => ':attribute 必须是一个有效的 IP 地址。',
    'ipv4'                 => ':attribute 必须是一个有效的 IPv4 地址。',
    'ipv6'                 => ':attribute 必须是一个有效的 IPv6 地址。',
    'json'                 => ':attribute 必须是一个有效的 JSON 字符串。',
    'lt'                   => [
        'numeric' => ':attribute 必须小于 :value。',
        'file'    => ':attribute 必须小于 :value KB。',
        'string'  => ':attribute 必须小于 :value 个字符。',
        'array'   => ':attribute 必须少于 :value 个项目。',
    ],
    'lte'                  => [
        'numeric' => ':attribute 必须小于或等于 :value。',
        'file'    => ':attribute 必须小于或等于 :value KB。',
        'string'  => ':attribute 必须小于或等于 :value 个字符。',
        'array'   => ':attribute 最多只能有 :value 个项目。',
    ],
    'max'                  => [
        'numeric' => ':attribute 不能大于 :max。',
        'file'    => ':attribute 不能大于 :max KB。',
        'string'  => ':attribute 不能超过 :max 个字符。',
        'array'   => ':attribute 最多只能有 :max 个项目。',
    ],
    'mimes'                => ':attribute 必须是类型为 :values 的文件。',
    'mimetypes'            => ':attribute 必须是类型为 :values 的文件。',
    'min'                  => [
        'numeric' => ':attribute 必须至少为 :min。',
        'file'    => ':attribute 必须至少为 :min KB。',
        'string'  => ':attribute 必须至少有 :min 个字符。',
        'array'   => ':attribute 必须至少有 :min 个项目。',
    ],
    'multiple_of'          => ':attribute 必须是 :value 的倍数。',
    'not_in'               => '所选中的 :attribute 无效。',
    'not_regex'            => ':attribute 格式无效。',
    'numeric'              => ':attribute 必须是一个数字。',
    'password'             => [
        'min'           => '密码至少需要 :min 个字符。',
        'mixed'         => '密码必须至少包含一个大写字母和一个小写字母。',
        'numbers'       => '密码必须至少包含一个数字。',
        'symbols'       => '密码必须至少包含一个符号。',
        'uncompromised' => '该密码曾出现在数据泄露事件中，无法使用。请设置其他密码。',
    ],
    'present'              => ':attribute 字段必须存在。',
    'regex'                => ':attribute 格式无效。',
    'required'             => ':attribute 字段不能为空。',
    'required_if'          => '当 :other 为 :value 时 :attribute 字段不能为空。',
    'required_unless'      => '除非 :other 在 :values 中，否则 :attribute 字段不能为空。',
    'required_with'        => '当 :values 存在时 :attribute 字段不能为空。',
    'required_with_all'    => '当 :values 都存在时 :attribute 字段不能为空。',
    'required_without'     => '当 :values 不存在时 :attribute 字段不能为空。',
    'required_without_all' => '当 :values 都不存在时 :attribute 字段不能为空。',
    'prohibited_if'        => '当 :other 为 :value 时禁止填写 :attribute 字段。',
    'prohibited_unless'    => '除非 :other 在 :values 中，否则禁止填写 :attribute 字段。',
    'same'                 => ':attribute 和 :other 必须一致。',
    'size'                 => [
        'numeric' => ':attribute 必须等于 :size。',
        'file'    => ':attribute 必须等于 :size KB。',
        'string'  => ':attribute 必须是 :size 个字符。',
        'array'   => ':attribute 必须包含 :size 个项目。',
    ],
    'starts_with'          => ':attribute 必须以以下之一开头：:values。',
    'string'               => ':attribute 必须是一个字符串。',
    'timezone'             => ':attribute 必须是一个有效的时区。',
    'unique'               => ':attribute 已被使用。',
    'uploaded'             => ':attribute 上传失败。',
    'url'                  => ':attribute 格式无效。',
    'uuid'                 => ':attribute 必须是一个有效的 UUID。',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
     */

    'custom'               => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap our attribute placeholder
    | with something more reader friendly such as "E-Mail Address" instead
    | of "email". This simply helps us make our message more expressive.
    |
     */

    'attributes'           => [],

];
