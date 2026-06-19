<!DOCTYPE html>
<html lang="ru">
<head><meta charset="utf-8"></head>
<body style="margin:0;padding:0;background:#f4f6fa;font-family:Arial,Helvetica,sans-serif;color:#1a2233;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f6fa;padding:24px 0;">
        <tr><td align="center">
            <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e3e8f0;">

                <tr><td style="background:#0d2440;padding:24px 32px;color:#fff;">
                    <span style="display:inline-block;width:32px;height:32px;background:#e8a317;color:#0d2440;border-radius:8px;text-align:center;line-height:32px;font-weight:bold;font-size:18px;">М</span>
                    <span style="font-size:18px;font-weight:bold;margin-left:8px;vertical-align:middle;">Меридиан Банк</span>
                </td></tr>

                <tr><td style="padding:32px;">
                    <h1 style="font-size:20px;margin:0 0 4px;">Результат расчёта</h1>
                    <p style="color:#6b7689;margin:0 0 24px;font-size:14px;">{{ $calculator->name }}</p>

                    @if (($result['type'] ?? 'loan') === 'savings')
                        <div style="background:#0d2440;border-radius:12px;padding:20px 24px;color:#fff;margin-bottom:20px;">
                            <div style="font-size:13px;color:rgba(255,255,255,.7);">Накопленная сумма</div>
                            <div style="font-size:30px;font-weight:bold;">{{ number_format($result['future_value'] ?? 0, 0, ',', ' ') }} ₽</div>
                        </div>
                        <table width="100%" cellpadding="8" style="font-size:14px;border-collapse:collapse;">
                            <tr><td style="color:#6b7689;">Ставка доходности</td><td align="right"><b>{{ $result['annual_rate'] ?? 0 }}% годовых</b></td></tr>
                            <tr><td style="color:#6b7689;">Начальная сумма</td><td align="right"><b>{{ number_format($result['initial'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                            <tr><td style="color:#6b7689;">Ежемесячный взнос</td><td align="right"><b>{{ number_format($result['monthly'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                            <tr><td style="color:#6b7689;">Срок</td><td align="right"><b>{{ $result['term_years'] ?? 0 }} лет</b></td></tr>
                            <tr><td style="color:#6b7689;">Сумма взносов</td><td align="right"><b>{{ number_format($result['contributions'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                            <tr><td style="color:#6b7689;">Начисленный доход</td><td align="right"><b style="color:#c98a0c;">{{ number_format($result['interest'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                        </table>
                    @else
                        <div style="background:#0d2440;border-radius:12px;padding:20px 24px;color:#fff;margin-bottom:20px;">
                            <div style="font-size:13px;color:rgba(255,255,255,.7);">Ежемесячный платёж</div>
                            <div style="font-size:30px;font-weight:bold;">{{ number_format($result['monthly_payment'] ?? 0, 0, ',', ' ') }} ₽</div>
                        </div>
                        <table width="100%" cellpadding="8" style="font-size:14px;border-collapse:collapse;">
                            <tr><td style="color:#6b7689;">Процентная ставка</td><td align="right"><b>{{ $result['annual_rate'] ?? 0 }}% годовых</b></td></tr>
                            @if (!empty($result['property_cost']))
                                <tr><td style="color:#6b7689;">Стоимость</td><td align="right"><b>{{ number_format($result['property_cost'], 0, ',', ' ') }} ₽</b></td></tr>
                                <tr><td style="color:#6b7689;">Первоначальный взнос</td><td align="right"><b>{{ number_format($result['down_payment'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                            @endif
                            <tr><td style="color:#6b7689;">Сумма кредита</td><td align="right"><b>{{ number_format($result['loan_amount'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                            <tr><td style="color:#6b7689;">Срок</td><td align="right"><b>{{ $result['term_years'] ?? 0 }} лет</b></td></tr>
                            <tr><td style="color:#6b7689;">Всего выплат</td><td align="right"><b>{{ number_format($result['total_paid'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                            <tr><td style="color:#6b7689;">Переплата</td><td align="right"><b style="color:#c98a0c;">{{ number_format($result['overpayment'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                            <tr><td style="color:#6b7689;">Необходимый доход</td><td align="right"><b>{{ number_format($result['required_income'] ?? 0, 0, ',', ' ') }} ₽</b></td></tr>
                        </table>
                    @endif
                </td></tr>

                <tr><td style="background:#f0f3f9;padding:18px 32px;color:#6b7689;font-size:12px;">
                    Расчёт носит справочный характер и не является публичной офертой.<br>
                    © {{ date('Y') }} Меридиан Банк.
                </td></tr>
            </table>
        </td></tr>
    </table>
</body>
</html>
