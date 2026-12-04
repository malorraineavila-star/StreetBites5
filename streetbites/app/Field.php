<?php
declare(strict_types=1);
defined('SB_ROOT') || exit;

/**
 * Builds the boxes of the pop-up forms (views/forms/). Each field gets an empty
 * <em data-error-for="..."> where assets/sb.js writes the message PHP sent back.
 */
final class Field
{
    private static function wrap(string $name, string $label, string $control, array $opt): string
    {
        $class = 'field' . (!empty($opt['wide']) ? ' field-wide' : '');
        $star = !empty($opt['required']) ? ' <b class="star" aria-hidden="true">*</b>' : '';
        $hint = !empty($opt['hint']) ? '<small class="field-hint">' . Html::e($opt['hint']) . '</small>' : '';
        return '<div class="' . $class . '"><label for="in-' . Html::e($name) . '">' . Html::e($label) . $star . '</label>'
            . $control . $hint . '<em class="field-error" data-error-for="' . Html::e($name) . '"></em></div>';
    }

    /** opt: type (text, date, number), required, max, min, placeholder, hint, wide, inputmode */
    public static function input(string $name, string $label, array $opt = []): string
    {
        $attrs = 'id="in-' . Html::e($name) . '" name="' . Html::e($name) . '" type="' . Html::e($opt['type'] ?? 'text') . '"';
        foreach (['max' => 'maxlength', 'min' => 'min', 'placeholder' => 'placeholder', 'inputmode' => 'inputmode', 'step' => 'step'] as $key => $html) {
            if (isset($opt[$key])) {
                $attrs .= " $html=\"" . Html::e($opt[$key]) . '"';
            }
        }
        if (!empty($opt['required'])) {
            $attrs .= ' required';
        }
        return self::wrap($name, $label, "<input $attrs>", $opt);
    }

    /** $choices: [value => label]. opt: required, wide, hint, extra (raw <option> HTML added at the end) */
    public static function select(string $name, string $label, array $choices, array $opt = []): string
    {
        $html = '<select id="in-' . Html::e($name) . '" name="' . Html::e($name) . '"' . (!empty($opt['required']) ? ' required' : '') . '>';
        $html .= '<option value="">Pick one…</option>';
        foreach ($choices as $value => $text) {
            $html .= '<option value="' . Html::e($value) . '">' . Html::e($text) . '</option>';
        }
        $html .= ($opt['extra'] ?? '') . '</select>';
        return self::wrap($name, $label, $html, $opt);
    }

    /** The hidden fields every form needs: which action, which record, the anti-CSRF token. */
    public static function hidden(string $action, array $more = []): string
    {
        $html = '<input type="hidden" name="_token" value="' . Html::e(Auth::token()) . '">'
            . '<input type="hidden" name="action" value="' . Html::e($action) . '">'
            . '<input type="hidden" name="id" value="">';
        foreach ($more as $name) {
            $html .= '<input type="hidden" name="' . Html::e($name) . '" value="">';
        }
        return $html;
    }
}
