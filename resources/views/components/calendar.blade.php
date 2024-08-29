@php
switch ($attributes->get('calendar_type')) {
    case config('const.CALENDAR_TYPE.MONTH'):
        // 月指定の時
        $placeholder = "YYYY-MM";
        break;
    case config('const.CALENDAR_TYPE.DAY'):
        // 日付指定の時
        $placeholder = "YYYY-MM-DD";
        break;
    case config('const.CALENDAR_TYPE.MINUTE'):
        // 時間指定の時
        $placeholder = "YYYY-MM-DD HH:mm";
        break;
}
@endphp

<div class="input-group date" id="{{ $id }}" data-target-input="nearest">
    {{ Form::text($name, old($name, $attributes->get('post_data') ?? ''), ['class' => 'form-control datetimepicker-input', 'data-target' => '#' . $id, 'autocomplete' => 'off', 'placeholder' => $placeholder]) }}
    <div class="input-group-append" data-target = "#{{ $id }}" data-toggle = 'datetimepicker'>
        <div class="input-group-text"><i class="fa fa-calendar"></i></div>
    </div>
</div>


@push('js')
    <script src="{{ asset('/js/jquery.inputmask.min.js') }}"></script>
    <script>
        $(function() {
            switch ({{ $attributes->get('calendar_type') }}) {
                case {{ config('const.CALENDAR_TYPE.MONTH') }}:
                    // 月指定の時
                    // 入力マスクの初期化
                    $('.datetimepicker-input').inputmask('datetime', {
                        inputFormat: "yyyy-mm",
                        placeholder: "{{ $placeholder }}",
                        clearIncomplete: true // 不完全な入力をクリア
                    });

                    // カレンダーの初期化
                    $('#{{ $id }}').datetimepicker({
                        dayViewHeaderFormat: 'YYYY-MM',
                        format: 'YYYY-MM',
                        locale: 'ja',
                        useCurrent: false,
                    });
                    break;

                case {{ config('const.CALENDAR_TYPE.DAY') }}:
                    // 日付指定の時
                    // 入力マスクの初期化
                    $('.datetimepicker-input').inputmask('datetime', {
                        inputFormat: "yyyy-mm-dd",
                        placeholder: "{{ $placeholder }}",
                        clearIncomplete: true // 不完全な入力をクリア
                    });

                    // カレンダーの初期化
                    $('#{{ $id }}').datetimepicker({
                        dayViewHeaderFormat: 'YYYY-MM-DD',
                        format: 'YYYY-MM-DD',
                        locale: 'ja',
                        useCurrent: false,
                    });
                    break;

                case {{ config('const.CALENDAR_TYPE.MINUTE') }}:
                    // 時間指定の時
                    // 入力マスクの初期化
                    $('.datetimepicker-input').inputmask('datetime', {
                        inputFormat: "yyyy-mm-dd HH:MM",
                        placeholder: "{{ $placeholder }}",
                        clearIncomplete: true // 不完全な入力をクリア
                    });

                    // カレンダーの初期化
                    $('#{{ $id }}').datetimepicker({
                        dayViewHeaderFormat: 'YYYY-MM-DD HH:mm',
                        format: 'YYYY-MM-DD HH:mm',
                        locale: 'ja',
                        sideBySide: true,
                        stepping: 5,
                        useCurrent: false,
                    });
                    break;
            }
        });
    </script>
@endpush
