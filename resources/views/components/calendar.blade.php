@php
switch ($attributes->get('calendar_type')) {
    case config('const.CALENDAR_TYPE.MONTH'):
        // 月指定の時
        $placeholder = config('const.CALENDAR_PLACEHOLDER.MONTH');
        $input_mask_placeholder = config('const.CALENDAR_INPUT_MASK_PLACEHOLDER.MONTH');
        break;
    case config('const.CALENDAR_TYPE.DAY'):
        // 日付指定の時
        $placeholder = config('const.CALENDAR_PLACEHOLDER.DAY');
        $input_mask_placeholder = config('const.CALENDAR_INPUT_MASK_PLACEHOLDER.DAY');
        break;
    case config('const.CALENDAR_TYPE.MINUTE'):
        // 時間指定の時
        $placeholder = config('const.CALENDAR_PLACEHOLDER.MINUTE');
        $input_mask_placeholder = config('const.CALENDAR_INPUT_MASK_PLACEHOLDER.MINUTE');
        break;
    case config('const.CALENDAR_TYPE.HOUR_ONLY'):
        // 時間のみの場合
        $placeholder = config('const.CALENDAR_PLACEHOLDER.HOUR_ONLY');
        $input_mask_placeholder = config('const.CALENDAR_INPUT_MASK_PLACEHOLDER.HOUR_ONLY');
        break;
}
@endphp

<div class="input-group date timepicker" id="{{ $id }}" data-target-input="nearest">
    {{ Form::text($name, old($name, $attributes->get('post_data') ?? ''), ['class' => 'form-control datetimepicker-input', 'data-target' => '#' . $id, 'autocomplete' => 'off', 'placeholder' => $placeholder]) }}
    <div class="input-group-append" data-target = "#{{ $id }}" data-toggle = 'datetimepicker'>
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
    </div>
</div>

@push('js')
<script src="{{ asset('/js/jquery.inputmask.min.js') }}"></script>
<script>
    $(function() {
        @switch($attributes->get('calendar_type'))
            // 月指定の場合
            @case(config('const.CALENDAR_TYPE.MONTH'))
                @php $inputFormat = "yyyy-mm" @endphp

                // カレンダーの初期化
                $('#{{ $id }}').datetimepicker({
                    dayViewHeaderFormat: 'YYYY-MM',
                    format: 'YYYY-MM',
                    locale: 'ja',
                    useCurrent: false,
                });
                @break

            // 日付指定の場合
            @case(config('const.CALENDAR_TYPE.DAY'))
                @php $inputFormat = "yyyy-mm-dd" @endphp

                // カレンダーの初期化
                $('#{{ $id }}').datetimepicker({
                    dayViewHeaderFormat: 'YYYY-MM-DD',
                    format: 'YYYY-MM-DD',
                    locale: 'ja',
                    useCurrent: false,
                });
                @break

            // 時間指定の場合
            @case(config('const.CALENDAR_TYPE.MINUTE'))
                @php $inputFormat = "yyyy-mm-dd HH:MM" @endphp

                // カレンダーの初期化
                $('#{{ $id }}').datetimepicker({
                    dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
                    format: 'YYYY-MM-DD HH:mm',
                    locale: 'ja',
                    sideBySide: true,
                    stepping: 5,
                    useCurrent: false,
                });
                @break

            // 時間のみの場合
            @case(config('const.CALENDAR_TYPE.HOUR_ONLY'))
                @php $inputFormat = "HH:MM" @endphp

                // 時間のみのピッカー初期化（stepping:1で分を保持）
                $('#{{ $id }}').datetimepicker({
                    format: 'HH:mm',
                    locale: 'ja',
                    stepping: 1,
                    useCurrent: false,
                });
                @break
        @endswitch

        // 入力マスクの初期化
        $('.datetimepicker-input').inputmask('datetime', {
            inputFormat: "{{ $inputFormat }}",
            placeholder : "{{ $input_mask_placeholder }}",
            clearIncomplete: true, // 不完全な入力をクリア
            showMaskOnHover: false,
        });
    });
</script>
@endpush
