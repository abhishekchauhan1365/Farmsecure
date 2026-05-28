<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Policy Certificate #{{ $policy->id }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1a1a2e; background: #fff; font-size: 13px; line-height: 1.5; }

        .page { padding: 50px 60px; max-width: 800px; margin: 0 auto; position: relative; }

        /* Watermark */
        .watermark { position: absolute; top: 35%; left: 15%; font-size: 110px; color: rgba(154, 56, 69, 0.04); font-weight: 900; transform: rotate(-30deg); letter-spacing: 12px; z-index: -1; text-transform: uppercase; white-space: nowrap; }

        /* Header / Branding */
        .header { border-bottom: 4px solid #9a3845; padding-bottom: 25px; margin-bottom: 35px; display: table; width: 100%; }
        .header-left { display: table-cell; width: 50%; vertical-align: bottom; }
        .header-right { display: table-cell; width: 50%; text-align: right; vertical-align: bottom; }
        
        .brand-name { font-size: 28px; font-weight: 900; color: #9a3845; letter-spacing: -0.5px; text-transform: uppercase; }
        .brand-tagline { font-size: 11px; color: #6b7280; margin-top: 4px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; }
        
        .doc-title { font-size: 22px; font-weight: 300; color: #111827; letter-spacing: 2px; text-transform: uppercase; margin-bottom: 5px; }
        .doc-id { font-size: 13px; color: #9a3845; font-weight: 700; letter-spacing: 1px; }

        /* Status Banner */
        .status-banner { background: #fdf0f2; border-left: 5px solid #9a3845; padding: 15px 20px; margin-bottom: 35px; display: table; width: 100%; }
        .status-cell-left { display: table-cell; vertical-align: middle; }
        .status-cell-right { display: table-cell; text-align: right; vertical-align: middle; }
        .status-text { font-size: 13px; color: #7a2535; font-weight: 600; }
        .status-badge { background: #9a3845; color: white; font-size: 11px; font-weight: 800; padding: 5px 14px; border-radius: 4px; letter-spacing: 1px; text-transform: uppercase; }

        /* Sections */
        .section { margin-bottom: 35px; }
        .section-title { font-size: 12px; font-weight: 800; color: #9a3845; text-transform: uppercase; letter-spacing: 1.5px; border-bottom: 1.5px solid #f3f4f6; padding-bottom: 8px; margin-bottom: 18px; }

        .grid-2 { display: table; width: 100%; }
        .grid-2 .col { display: table-cell; width: 50%; vertical-align: top; padding-right: 30px; }
        .grid-2 .col:last-child { padding-right: 0; }

        .field { margin-bottom: 16px; }
        .field-label { font-size: 10px; color: #9ca3af; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px; font-weight: 600; }
        .field-value { font-size: 14px; color: #111827; font-weight: 700; }
        .field-value.accent { color: #9a3845; font-size: 16px; }
        
        /* Financial Summary Box */
        .financial-box { border: 2px solid #e5e7eb; border-radius: 6px; padding: 0; display: table; width: 100%; margin-bottom: 35px; background: #fafafa; }
        .fin-item { display: table-cell; width: 33.33%; text-align: center; padding: 20px; }
        .fin-item + .fin-item { border-left: 1px solid #e5e7eb; }
        .fin-num { font-size: 24px; font-weight: 900; color: #111827; }
        .fin-num.highlight { color: #9a3845; }
        .fin-label { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; margin-top: 6px; font-weight: 700; }

        /* Terms & Conditions preview */
        .terms { background: #f9fafb; padding: 15px; border: 1px solid #e5e7eb; border-radius: 4px; font-size: 10px; color: #6b7280; text-align: justify; margin-bottom: 40px; }

        /* Signatures */
        .signatures { display: table; width: 100%; margin-top: 50px; margin-bottom: 20px; }
        .sig-block { display: table-cell; width: 50%; text-align: center; }
        .sig-line { border-bottom: 1px solid #111827; width: 70%; margin: 0 auto 8px auto; height: 40px; }
        .sig-name { font-size: 12px; font-weight: 700; color: #111827; }
        .sig-title { font-size: 10px; color: #6b7280; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px; }

        /* Footer */
        .footer { border-top: 1px solid #e5e7eb; padding-top: 20px; display: table; width: 100%; }
        .footer-left { display: table-cell; width: 70%; font-size: 10px; color: #9ca3af; }
        .footer-right { display: table-cell; width: 30%; text-align: right; font-size: 10px; color: #9a3845; font-weight: 700; }
    </style>
</head>
<body>
<div class="page">
    <div class="watermark">AGRISHIELD</div>
    
    {{-- Header --}}
    <div class="header">
        <div class="header-left">
            <div class="brand-name">AgriShield</div>
            <div class="brand-tagline">Premium Crop Protection</div>
        </div>
        <div class="header-right">
            <div class="doc-title">Certificate of Insurance</div>
            <div class="doc-id">POLICY NO. {{ str_pad($policy->id, 8, '0', STR_PAD_LEFT) }}</div>
        </div>
    </div>

    {{-- Status Banner --}}
    <div class="status-banner">
        <div class="status-cell-left">
            <span class="status-text">This policy is officially BOUND and ACTIVE. Coverage is currently in force.</span>
        </div>
        <div class="status-cell-right">
            <span class="status-badge">ACTIVE</span>
        </div>
    </div>

    {{-- Section: Policyholder --}}
    <div class="section">
        <div class="section-title">Insured Details (The Farmer)</div>
        <div class="grid-2">
            <div class="col">
                <div class="field">
                    <div class="field-label">Insured Name</div>
                    <div class="field-value">{{ $policy->farmer->name }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Registered Email</div>
                    <div class="field-value">{{ $policy->farmer->email }}</div>
                </div>
            </div>
            <div class="col">
                <div class="field">
                    <div class="field-label">Farming Region</div>
                    <div class="field-value">{{ $policy->farmer->farmerProfile->region ?? 'N/A' }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Total Land Size</div>
                    <div class="field-value">{{ $policy->farmer->farmerProfile->land_size ?? 'N/A' }} Acres</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Financial Box --}}
    <div class="financial-box">
        <div class="fin-item">
            <div class="fin-num highlight">₹{{ number_format($policy->plan->coverage, 0) }}</div>
            <div class="fin-label">Maximum Payout Coverage</div>
        </div>
        <div class="fin-item">
            <div class="fin-num">₹{{ number_format($policy->plan->premium, 0) }}</div>
            <div class="fin-label">Total Annual Premium</div>
        </div>
        <div class="fin-item">
            <div class="fin-num">{{ $policy->plan->duration }}</div>
            <div class="fin-label">Policy Term (Months)</div>
        </div>
    </div>

    {{-- Section: Plan Details --}}
    <div class="section">
        <div class="section-title">Underwriting & Plan Details</div>
        <div class="grid-2">
            <div class="col">
                <div class="field">
                    <div class="field-label">Insured Crop Type</div>
                    <div class="field-value accent">{{ $policy->plan->crop_type }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Insurance Provider (Issuer)</div>
                    <div class="field-value">{{ $policy->plan->proposer->proposerProfile->company_name ?? $policy->plan->proposer->name }}</div>
                </div>
            </div>
            <div class="col">
                <div class="field">
                    <div class="field-label">Policy Effective Date</div>
                    <div class="field-value">{{ \Carbon\Carbon::parse($policy->start_date)->format('F d, Y') }}</div>
                </div>
                <div class="field">
                    <div class="field-label">Policy Expiration Date</div>
                    <div class="field-value">{{ \Carbon\Carbon::parse($policy->end_date)->format('F d, Y') }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Terms --}}
    <div class="terms">
        <strong>Coverage Agreement:</strong> In consideration of the payment of the premium, in reliance upon the statements in the declarations made by the Insured, and subject to all terms, conditions, and exclusions of this policy, the Issuer agrees to provide the insurance coverage as stated above. In the event of a covered peril resulting in yield loss, claims must be filed within 15 days of the occurrence via the AgriShield platform.
    </div>

    {{-- Signatures --}}
    <div class="signatures">
        <div class="sig-block">
            <div class="sig-line"></div>
            <div class="sig-name">{{ $policy->farmer->name }}</div>
            <div class="sig-title">Signature of Insured</div>
        </div>
        <div class="sig-block">
            <div class="sig-line">
                <!-- Fake digital signature text -->
                <span style="font-family: 'Courier New', Courier, monospace; font-size: 16px; color: #9a3845; font-style: italic;">
                    Authorized Agent
                </span>
            </div>
            <div class="sig-name">{{ $policy->plan->proposer->proposerProfile->company_name ?? $policy->plan->proposer->name }}</div>
            <div class="sig-title">Authorized Issuer Representative</div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <div class="footer-left">
            This certificate is digitally generated and requires no physical signature.<br>
            To verify authenticity or file a claim, please visit your AgriShield dashboard.
        </div>
        <div class="footer-right">
            Generated: {{ now()->format('M d, Y - H:i') }}<br>
            AgriShield System
        </div>
    </div>
</div>
</body>
</html>
