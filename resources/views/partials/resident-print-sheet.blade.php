@php
    $subject = $subject ?? (object) [];
    $recordType = $recordType ?? 'owner';

    $text = static function ($value): string {
        return trim((string) ($value ?? ''));
    };

    $dateText = static function ($value) use ($text): string {
        $value = $text($value);

        if ($value === '') {
            return '';
        }

        try {
            return \Illuminate\Support\Carbon::parse($value)->format('m/d/Y');
        } catch (\Throwable $exception) {
            return $value;
        }
    };

    $parseRows = static function ($value, int $columns): array {
        $rows = [];
        $lines = preg_split('/\r\n|\r|\n/', (string) ($value ?? '')) ?: [];

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $parts = array_map('trim', explode('|', $line));
            $rows[] = array_slice(array_pad($parts, $columns, ''), 0, $columns);
        }

        return $rows;
    };

    $fillRows = static function (array $rows, int $minRows, int $columns): array {
        while (count($rows) < $minRows) {
            $rows[] = array_fill(0, $columns, '');
        }

        return $rows;
    };

    $isOwner = $recordType === 'owner';
    $contractEnd = $isOwner ? '' : $dateText($subject->contractEnd ?? '');
    $signatureLabel = $isOwner ? "Owner's Signature over Printed Name" : "Tenant's Signature over Printed Name";

    $kidsRows = $fillRows($parseRows($subject->kids ?? '', 5), 4, 5);
    $relativeRows = $fillRows($parseRows($subject->relatives ?? '', 3), 3, 3);
    $helperRows = $fillRows($parseRows($subject->helpers ?? '', 5), 3, 5);
    $needRows = $fillRows($parseRows($subject->needs ?? '', 4), 2, 4);
    $vehicleRows = $fillRows($parseRows($subject->vehicles ?? '', 5), 4, 5);
    $emergencyRows = $parseRows($subject->emergencyList ?? '', 3);

    if ($emergencyRows === []) {
        $fallbackEmergency = [
            $text($subject->emergencyName ?? ''),
            $text($subject->emergencyRelation ?? ''),
            $text($subject->emergencyContact ?? ''),
        ];

        if (implode('', $fallbackEmergency) !== '') {
            $emergencyRows[] = $fallbackEmergency;
        }
    }

    $emergencyRows = $fillRows($emergencyRows, 3, 3);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Resident Information Sheet</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 4mm 6mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #ececec;
            color: #111;
            font-family: Arial, Helvetica, sans-serif;
        }

        .screen-actions {
            position: sticky;
            top: 0;
            z-index: 10;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 12px 18px;
            background: #fff;
            border-bottom: 1px solid #d7d7d7;
        }

        .screen-actions button {
            border: 1px solid #1f1f1f;
            background: #fff;
            color: #111;
            padding: 8px 14px;
            font-size: 14px;
            cursor: pointer;
        }

        .print-sheet {
            width: 794px;
            margin: 14px auto 24px;
            background: #fff;
            box-shadow: 0 2px 14px rgba(0, 0, 0, 0.08);
        }

        .page {
            width: 100%;
            height: 1122px;
            padding: 22px 28px 20px;
            overflow: hidden;
            page-break-after: always;
            break-after: page;
        }

        .page:last-child {
            page-break-after: auto;
        }

        .logo-box {
            width: 260px;
            height: 74px;
            border: 1px solid #6d6d6d;
            margin: 0 0 22px 18px;
            overflow: hidden;
            background: #fff;
            display: flex;
            align-items: stretch;
            padding: 6px 10px;
        }

        .logo-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            object-position: left top;
            display: block;
        }

        .title {
            margin: 0 0 28px;
            text-align: center;
            font-size: 22px;
            font-weight: 700;
        }

        .header-lines {
            display: grid;
            grid-template-columns: 1fr 1.3fr 1fr;
            gap: 10px;
            margin-bottom: 14px;
        }

        .line-item {
            display: flex;
            align-items: flex-end;
            gap: 6px;
            min-width: 0;
            font-size: 12px;
            font-weight: 700;
        }

        .line-fill {
            flex: 1;
            min-height: 16px;
            border-bottom: 1px solid #111;
            padding: 0 2px 1px;
            font-weight: 400;
            font-size: 12px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .choice-row {
            display: grid;
            grid-template-columns: auto auto 1fr;
            gap: 24px;
            align-items: center;
            margin-bottom: 18px;
            padding-left: 32px;
        }

        .choice {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 12px;
            font-weight: 700;
        }

        .box {
            width: 16px;
            height: 16px;
            border: 1px solid #8f8f8f;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            line-height: 1;
        }

        .section-label {
            margin: 0 0 3px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1.1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        td,
        th {
            border: 1px solid #bcbcbc;
            padding: 4px 8px;
            vertical-align: top;
        }

        th {
            font-size: 11px;
            font-weight: 400;
            text-align: center;
        }

        .field-cell {
            height: 32px;
            overflow: hidden;
        }

        .cell-label {
            display: block;
            font-size: 10px;
            font-weight: 400;
            line-height: 1.15;
        }

        .cell-value {
            display: block;
            margin-top: 2px;
            min-height: 12px;
            max-height: 16px;
            font-size: 10px;
            font-weight: 400;
            line-height: 1.18;
            overflow: hidden;
            word-break: break-word;
        }

        .grid-table td {
            height: 22px;
            max-height: 22px;
            font-size: 10px;
            line-height: 1.15;
            overflow: hidden;
            word-break: break-word;
        }

        .grid-table {
            table-layout: fixed;
        }

        .profile-table {
            table-layout: fixed;
        }

        .profile-table .acr-cell .cell-label,
        .profile-table .tin-cell .cell-label {
            white-space: nowrap;
        }

        .profile-table .acr-cell .cell-value,
        .profile-table .tin-cell .cell-value {
            max-height: 28px;
            line-height: 1.15;
        }

        .grid-table th {
            height: 24px;
            overflow: hidden;
        }

        .kids-table {
            margin-bottom: 0;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .kids-table th {
            height: 20px;
            padding: 2px 8px;
        }

        .kids-table td {
            height: 16px;
            max-height: 16px;
            padding: 1px 8px;
        }

        .left {
            text-align: left;
        }

        .signature-block {
            width: 390px;
            margin: 80px 0 0 auto;
        }

        .signature-line {
            border-top: 1px solid #111;
            padding-top: 8px;
            text-align: center;
            font-size: 12px;
            font-weight: 400;
        }

        .date-line {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            margin-top: 30px;
            font-size: 12px;
            font-weight: 400;
        }

        .date-line span:last-child {
            flex: 1;
            min-height: 16px;
            border-bottom: 1px solid #111;
        }

        @media print {
            body {
                background: #fff;
            }

            .screen-actions {
                display: none !important;
            }

            .print-sheet {
                width: auto;
                margin: 0;
                box-shadow: none;
            }

            .page {
                height: 277mm;
                padding: 7mm 10mm 10mm;
                break-after: page;
            }
        }
    </style>
</head>
<body>
    <div class="screen-actions">
        <button type="button" onclick="window.print()">Print</button>
        <button type="button" onclick="window.close()">Close</button>
    </div>

    <div class="print-sheet">
        <section class="page">
            <div class="logo-box">
                <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" class="logo-image" />
            </div>

            <h1 class="title">RESIDENT&rsquo;S INFORMATION SHEET</h1>

            <div class="header-lines">
                <div class="line-item">
                    <span>&lt;Tower or Phase&gt;:</span>
                    <span class="line-fill">{{ $text($subject->tower ?? '') }}</span>
                </div>
                <div class="line-item">
                    <span>&lt;Unit No. or Block No.&gt;:</span>
                    <span class="line-fill">{{ $text($subject->unit ?? '') }}</span>
                </div>
                <div class="line-item">
                    <span>&lt;Parking or Lot No.&gt;:</span>
                    <span class="line-fill">{{ $text($subject->parking ?? '') }}</span>
                </div>
            </div>

            <div class="choice-row">
                <div class="choice">
                    <span class="box">{!! $isOwner ? '&#10003;' : '' !!}</span>
                    <span>Owner</span>
                </div>
                <div class="choice">
                    <span class="box">{!! $isOwner ? '' : '&#10003;' !!}</span>
                    <span>Tenant</span>
                </div>
                <div class="line-item">
                    <span>/ Contract Ends on:</span>
                    <span class="line-fill">{{ $contractEnd }}</span>
                </div>
            </div>

            <h2 class="section-label">Resident&rsquo;s Data</h2>
            <table class="profile-table">
                <colgroup>
                    <col style="width: 14%;">
                    <col style="width: 24%;">
                    <col style="width: 18%;">
                    <col style="width: 14%;">
                    <col style="width: 30%;">
                </colgroup>
                <tr>
                    <td class="field-cell"><span class="cell-label">Title</span><span class="cell-value">{{ $text($subject->title ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Last Name</span><span class="cell-value">{{ $text($subject->last ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">First Name</span><span class="cell-value">{{ $text($subject->first ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Middle Name</span><span class="cell-value">{{ $text($subject->middle ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell"><span class="cell-label">Birthdate (mm/dd/yyyy)</span><span class="cell-value">{{ $dateText($subject->birth ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Gender</span><span class="cell-value">{{ $text($subject->gender ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Civil Status</span><span class="cell-value">{{ $text($subject->civil ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Nationality</span><span class="cell-value">{{ $text($subject->nationality ?? '') }}</span></td>
                    <td class="field-cell acr-cell"><span class="cell-label">ACR No. (for foreigners)</span><span class="cell-value">{{ $text($subject->acr ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="2"><span class="cell-label">Company Name</span><span class="cell-value">{{ $text($subject->company ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Profession</span><span class="cell-value">{{ $text($subject->profession ?? '') }}</span></td>
                    <td class="field-cell tin-cell"><span class="cell-label">Tax Identification No.</span><span class="cell-value">{{ $text($subject->tin ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="3"><span class="cell-label">Permanent Address</span><span class="cell-value">{{ $text($subject->permanent ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Preferred Mailing Address</span><span class="cell-value">{{ $text($subject->mailing ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="2"><span class="cell-label">Mobile Phone No.</span><span class="cell-value">{{ $text($subject->mobile ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Home Phone No.</span><span class="cell-value">{{ $text($subject->home ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Work Phone No.</span><span class="cell-value">{{ $text($subject->work ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="3"><span class="cell-label">Personal E-mail Address</span><span class="cell-value">{{ $text($subject->emailPersonal ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Work E-mail Address</span><span class="cell-value">{{ $text($subject->emailWork ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="3"><span class="cell-label">Hobbies / Interests</span><span class="cell-value">{{ $text($subject->hobbies ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Sports</span><span class="cell-value">{{ $text($subject->sports ?? '') }}</span></td>
                </tr>
            </table>

            <h2 class="section-label">Spouse&rsquo;s Data</h2>
            <table class="profile-table">
                <colgroup>
                    <col style="width: 14%;">
                    <col style="width: 24%;">
                    <col style="width: 18%;">
                    <col style="width: 14%;">
                    <col style="width: 30%;">
                </colgroup>
                <tr>
                    <td class="field-cell"><span class="cell-label">Title</span><span class="cell-value">{{ $text($subject->spouseTitle ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Last Name</span><span class="cell-value">{{ $text($subject->spouseLast ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">First Name</span><span class="cell-value">{{ $text($subject->spouseFirst ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Middle Name</span><span class="cell-value">{{ $text($subject->spouseMiddle ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell"><span class="cell-label">Birthdate (mm/dd/yyyy)</span><span class="cell-value">{{ $dateText($subject->spouseBirth ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Gender</span><span class="cell-value">{{ $text($subject->spouseGender ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Civil Status</span><span class="cell-value">{{ $text($subject->spouseCivil ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Nationality</span><span class="cell-value">{{ $text($subject->spouseNationality ?? '') }}</span></td>
                    <td class="field-cell acr-cell"><span class="cell-label">ACR No. (for foreigners)</span><span class="cell-value">{{ $text($subject->spouseACR ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="2"><span class="cell-label">Company Name</span><span class="cell-value">{{ $text($subject->spouseCompany ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Profession</span><span class="cell-value">{{ $text($subject->spouseProfession ?? '') }}</span></td>
                    <td class="field-cell tin-cell"><span class="cell-label">Tax Identification No.</span><span class="cell-value">{{ $text($subject->spouseTIN ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="2"><span class="cell-label">Mobile Phone No.</span><span class="cell-value">{{ $text($subject->spouseMobile ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Home Phone No.</span><span class="cell-value">{{ $text($subject->spouseHome ?? '') }}</span></td>
                    <td class="field-cell"><span class="cell-label">Work Phone No.</span><span class="cell-value">{{ $text($subject->spouseWork ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="3"><span class="cell-label">Personal E-mail Address</span><span class="cell-value">{{ $text($subject->spouseEmailPersonal ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Work E-mail Address</span><span class="cell-value">{{ $text($subject->spouseEmailWork ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="field-cell" colspan="3"><span class="cell-label">Hobbies / Interests</span><span class="cell-value">{{ $text($subject->spouseHobbies ?? '') }}</span></td>
                    <td class="field-cell" colspan="2"><span class="cell-label">Sports</span><span class="cell-value">{{ $text($subject->spouseSports ?? '') }}</span></td>
                </tr>
            </table>

            <h2 class="section-label">Kids&rsquo; Information</h2>
            <table class="grid-table kids-table">
                <tr>
                    <th style="width:46%;">Name</th>
                    <th style="width:10%;">Gender</th>
                    <th style="width:10%;">Age</th>
                    <th style="width:15%;">Birthdate</th>
                    <th style="width:19%;">Grade / Year Level</th>
                </tr>
                @foreach ($kidsRows as $row)
                    <tr>
                        <td class="left">{{ $row[0] }}</td>
                        <td>{{ $row[1] }}</td>
                        <td>{{ $row[2] }}</td>
                        <td>{{ $dateText($row[3]) }}</td>
                        <td>{{ $row[4] }}</td>
                    </tr>
                @endforeach
            </table>
        </section>

        <section class="page">
            <div class="logo-box">
                <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" class="logo-image" />
            </div>

            <h2 class="section-label">Other Relatives (or others) Living in the Unit</h2>
            <table class="grid-table">
                <tr>
                    <th style="width:43%;">Name</th>
                    <th style="width:12%;">Age</th>
                    <th style="width:45%;">Relation</th>
                </tr>
                @foreach ($relativeRows as $row)
                    <tr>
                        <td class="left">{{ $row[0] }}</td>
                        <td>{{ $row[1] }}</td>
                        <td class="left">{{ $row[2] }}</td>
                    </tr>
                @endforeach
            </table>

            <h2 class="section-label">Domestic Helpers / Driver</h2>
            <table class="grid-table">
                <tr>
                    <th style="width:43%;">Name</th>
                    <th style="width:21%;">Position</th>
                    <th style="width:11%;">Stay-in</th>
                    <th style="width:11%;">Stay-out</th>
                    <th style="width:14%;">Day Off</th>
                </tr>
                @foreach ($helperRows as $row)
                    <tr>
                        <td class="left">{{ $row[0] }}</td>
                        <td class="left">{{ $row[1] }}</td>
                        <td>{{ $row[2] }}</td>
                        <td>{{ $row[3] }}</td>
                        <td>{{ $row[4] }}</td>
                    </tr>
                @endforeach
            </table>

            <h2 class="section-label">With Special Needs (During Emergencies)</h2>
            <table class="grid-table">
                <tr>
                    <th style="width:43%;">Name</th>
                    <th style="width:8%;">PWD</th>
                    <th style="width:14%;">Others</th>
                    <th style="width:35%;">Description / Instruction</th>
                </tr>
                @foreach ($needRows as $row)
                    <tr>
                        <td class="left">{{ $row[0] }}</td>
                        <td>{{ $row[1] }}</td>
                        <td>{{ $row[2] }}</td>
                        <td class="left">{{ $row[3] }}</td>
                    </tr>
                @endforeach
            </table>

            <h2 class="section-label">Registered Vehicles</h2>
            <table class="grid-table">
                <tr>
                    <th style="width:20%;">Type</th>
                    <th style="width:21%;">Brand</th>
                    <th style="width:19%;">Model</th>
                    <th style="width:21%;">Color</th>
                    <th style="width:19%;">Plate No.</th>
                </tr>
                @foreach ($vehicleRows as $row)
                    <tr>
                        <td class="left">{{ $row[0] }}</td>
                        <td class="left">{{ $row[1] }}</td>
                        <td class="left">{{ $row[2] }}</td>
                        <td class="left">{{ $row[3] }}</td>
                        <td class="left">{{ $row[4] }}</td>
                    </tr>
                @endforeach
            </table>

            <h2 class="section-label">Contact Person In Case of Emergency (should not be living in the unit)</h2>
            <table class="grid-table">
                <tr>
                    <th style="width:43%;">Name</th>
                    <th style="width:21%;">Relation</th>
                    <th style="width:36%;">Contact Numbers</th>
                </tr>
                @foreach ($emergencyRows as $row)
                    <tr>
                        <td class="left">{{ $row[0] }}</td>
                        <td class="left">{{ $row[1] }}</td>
                        <td class="left">{{ $row[2] }}</td>
                    </tr>
                @endforeach
            </table>

            <div class="signature-block">
                <div class="signature-line">{{ $signatureLabel }}</div>
                <div class="date-line">
                    <span>Date:</span>
                    <span>{{ $dateText(now()) }}</span>
                </div>
            </div>
        </section>
    </div>

    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 350);
        });
    </script>
</body>
</html>
