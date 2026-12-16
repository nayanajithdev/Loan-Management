<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$pageTitle = 'Calculator';
$activePage = 'calculator';
$defaultInterestRate = system_setting($pdo, 'default_interest_rate', '0.00');
$defaultInterestRateType = 'amount_based';
$defaultInterestRateMonths = normalize_interest_rate_months((int) system_setting($pdo, 'default_interest_rate_months', '1'));
$defaultFrequency = system_setting($pdo, 'default_installment_frequency', 'daily');
$defaultTimeframeValue = (int) system_setting($pdo, 'default_timeframe_value', '30');
$defaultTimeframeUnit = system_setting($pdo, 'default_timeframe_unit', 'days');

if (!in_array($defaultFrequency, ['daily', 'weekly', 'monthly'], true)) {
    $defaultFrequency = 'daily';
}
if (!in_array($defaultTimeframeUnit, ['days', 'months'], true)) {
    $defaultTimeframeUnit = 'days';
}
$defaultTimeframeValue = max(1, $defaultTimeframeValue);
$defaultInstallmentCount = installment_count_from_timeframe($defaultFrequency, $defaultTimeframeValue, $defaultTimeframeUnit);

require __DIR__ . '/../includes/layout_start.php';
?>

<form id="loan-form" class="calculator-layout" data-money-decimals="<?= e((string) money_display_decimals($pdo)) ?>" onsubmit="return false;">
    <section class="panel calculator-input-panel">
    <div class="panel-head">
        <h2 class="panel-title">Loan Calculator</h2>
    </div>

        <div class="calculator-input-grid">
        <div class="field">
        <input type="hidden" name="issued_date" value="<?= e(today()) ?>">
            <label>Principal Amount</label>
            <input type="number" step="0.01" name="principal_amount" required>
        </div>
        <div class="field">
            <label>Interest Rate (%)</label>
            <div class="combo-field combo-field-interest">
                <input type="number" step="0.01" name="interest_rate" value="<?= e($defaultInterestRate) ?>" required>
                <select name="interest_rate_type" required>
                    <option value="amount_based" <?= $defaultInterestRateType === 'amount_based' ? 'selected' : '' ?>>Amount Based</option>
                    <option value="monthly" <?= $defaultInterestRateType === 'monthly' ? 'selected' : '' ?>>Monthly</option>
                </select>
            </div>
        </div>
        <div class="field" data-interest-months-field>
            <label>Calculate Interest Rate (months)</label>
            <input type="number" min="1" name="interest_rate_months" value="<?= e((string) $defaultInterestRateMonths) ?>">
        </div>
        <div class="field">
            <label>Installment Frequency</label>
            <select name="installment_frequency" required>
                <option value="daily" <?= $defaultFrequency === 'daily' ? 'selected' : '' ?>>Daily</option>
                <option value="weekly" <?= $defaultFrequency === 'weekly' ? 'selected' : '' ?>>Weekly</option>
                <option value="monthly" <?= $defaultFrequency === 'monthly' ? 'selected' : '' ?>>Monthly</option>
            </select>
        </div>
        <div class="field">
            <label>Timeframe</label>
            <div class="combo-field">
                <input type="number" min="1" name="timeframe_value" value="<?= e((string) $defaultTimeframeValue) ?>" required>
                <select name="timeframe_unit" required>
                    <option value="days" <?= $defaultTimeframeUnit === 'days' ? 'selected' : '' ?>>Days</option>
                    <option value="months" <?= $defaultTimeframeUnit === 'months' ? 'selected' : '' ?>>Months</option>
                </select>
            </div>
        </div>
        </div>
    </section>
    <aside class="create-loan-preview-panel calculator-preview-panel">
            <h3 class="create-loan-preview-title">Repayment Preview</h3>
            <div class="calc-preview-grid calc-preview-grid-four create-loan-preview-grid">
                <div class="calc-preview-item">
                    <p>Total Repayable</p>
                    <h3><?= e(currency_label($pdo)) ?> <span id="preview-total"><?= e(money(0, money_display_decimals($pdo))) ?></span></h3>
                </div>
                <div class="calc-preview-item">
                    <p>Per Installment</p>
                    <h3><?= e(currency_label($pdo)) ?> <span id="preview-installment"><?= e(money(0, money_display_decimals($pdo))) ?></span></h3>
                </div>
                <div class="calc-preview-item">
                    <p>No. of Installments</p>
                    <h3><span id="preview-installment-count"><?= e((string) $defaultInstallmentCount) ?></span></h3>
                </div>
                <div class="calc-preview-item">
                    <p>Loan End Date (<?= e(trim(system_setting($pdo, 'date_format', 'd/m/Y')) ?: 'd/m/Y') ?>)</p>
                    <h3><span id="preview-end-date">-</span></h3>
                </div>
            </div>
    </aside>
</form>

<?php require __DIR__ . '/../includes/layout_end.php';
