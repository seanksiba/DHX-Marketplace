<?php
/**
 * Renders a form field wrapper with optional required star, error slot, and completion check.
 *
 * @param array{
 * id: string,
 * label: string,
 * required?: bool,
 * type?: string,
 * name?: string,
 * placeholder?: string,
 * value?: string,
 * control?: 'input'|'textarea'|'select',
 * options?: array<array{value:string,label:string}>,
 * rows?: int,
 * inputmode?: string,
 * maxlength?: int,
 * min?: int,
 * step?: string,
 * extra_class?: string
 * } $field
 */
function dhx_form_field(array $field): void
{
    $id = $field['id'];
    $label = $field['label'];
    $required = !empty($field['required']);
    $control = $field['control'] ?? 'input';
    $type = $field['type'] ?? 'text';
    $name = $field['name'] ?? $id;
    $placeholder = $field['placeholder'] ?? '';
    $value = $field['value'] ?? '';
    $extra = $field['extra_class'] ?? '';
    $reqAttr = $required ? ' required' : '';
    $reqStar = $required ? '<span class="field-required" aria-hidden="true">*</span>' : '';
    ?>
    <div class="dhx-field <?php echo htmlspecialchars($extra); ?>" data-field="<?php echo htmlspecialchars($id); ?>">
        <label class="dhx-field-label" for="<?php echo htmlspecialchars($id); ?>">
            <?php echo htmlspecialchars($label); ?><?php echo $reqStar; ?>
        </label>
        <div class="dhx-field-control">
            <?php if ($control === 'textarea') : ?>
                <textarea
                    id="<?php echo htmlspecialchars($id); ?>"
                    name="<?php echo htmlspecialchars($name); ?>"
                    rows="<?php echo (int) ($field['rows'] ?? 6); ?>"
                    placeholder="<?php echo htmlspecialchars($placeholder); ?>"
                    class="dhx-control dhx-textarea"
                    <?php echo $reqAttr; ?>
                ><?php echo htmlspecialchars($value); ?></textarea>
            <?php elseif ($control === 'select') : ?>
                <select
                    id="<?php echo htmlspecialchars($id); ?>"
                    name="<?php echo htmlspecialchars($name); ?>"
                    class="dhx-control dhx-select"
                    <?php echo $reqAttr; ?>
                >
                    <?php if ($placeholder !== '') : ?>
                        <option value="" disabled <?php echo $value === '' ? 'selected' : ''; ?>><?php echo htmlspecialchars($placeholder); ?></option>
                    <?php endif; ?>
                    <?php foreach ($field['options'] ?? [] as $opt) : ?>
                        <option value="<?php echo htmlspecialchars($opt['value']); ?>" <?php echo $value === $opt['value'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($opt['label']); ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="dhx-chevron" aria-hidden="true"></span>
            <?php else : ?>
                <input
                    type="<?php echo htmlspecialchars($type); ?>"
                    id="<?php echo htmlspecialchars($id); ?>"
                    name="<?php echo htmlspecialchars($name); ?>"
                    value="<?php echo htmlspecialchars($value); ?>"
                    placeholder="<?php echo htmlspecialchars($placeholder); ?>"
                    class="dhx-control dhx-input"
                    <?php echo $reqAttr; ?>
                    <?php if (!empty($field['inputmode'])) : ?>inputmode="<?php echo htmlspecialchars($field['inputmode']); ?>"<?php endif; ?>
                    <?php if (!empty($field['maxlength'])) : ?>maxlength="<?php echo (int) $field['maxlength']; ?>"<?php endif; ?>
                    <?php if (isset($field['min'])) : ?>min="<?php echo (int) $field['min']; ?>"<?php endif; ?>
                    <?php if (!empty($field['step'])) : ?>step="<?php echo htmlspecialchars($field['step']); ?>"<?php endif; ?>
                >
            <?php endif; ?>
            
            <span class="field-status field-status-check" aria-hidden="true" hidden>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="#e5a00d" stroke-width="2"/><path d="M8 12.5l2.5 2.5L16 9" stroke="#e5a00d" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </span>
        </div>
        <p class="field-error" role="alert" hidden></p>
    </div>
    <?php
}