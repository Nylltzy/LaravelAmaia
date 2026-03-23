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
    <title>Resident's Information Sheet</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fff;
            color: #111;
            font-family: "Trebuchet MS", Arial, sans-serif;
            font-size: 12px;
        }

        .sheet {
            max-width: 980px;
            margin: 0 auto;
        }

        .page {
            min-height: 100vh;
            padding: 18px 22px 24px;
            page-break-after: always;
        }

        .page:last-child {
            page-break-after: auto;
        }

        .logo {
            width: 240px;
            margin-bottom: 34px;
        }

        .logo img {
            display: block;
            width: 100%;
            height: auto;
        }

        .title {
            margin: 0 0 26px;
            text-align: center;
            font-size: 24px;
            font-weight: 700;
        }

        .top-grid {
            display: grid;
            grid-template-columns: 1.05fr 1.15fr 1fr;
            gap: 12px;
            margin-bottom: 18px;
        }

        .checkbox-row {
            display: grid;
            grid-template-columns: auto auto 1fr;
            gap: 14px;
            align-items: end;
            margin-bottom: 22px;
        }

        .line-field {
            display: flex;
            align-items: flex-end;
            gap: 6px;
            min-width: 0;
        }

        .line-label {
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .line-value {
            flex: 1;
            min-height: 18px;
            padding: 0 3px 1px;
            border-bottom: 1px solid #000;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .choice {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .box {
            width: 17px;
            height: 17px;
            border: 1px solid #777;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            line-height: 1;
        }

        .section-label {
            margin: 0 0 2px;
            font-size: 13px;
            font-weight: 700;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 24px;
        }

        td,
        th {
            border: 1px solid #b6b6b6;
            padding: 4px 8px;
            vertical-align: top;
        }

        .form-cell {
            height: 38px;
        }

        .cell-label {
            display: block;
            font-size: 12px;
        }

        .cell-value {
            display: block;
            min-height: 15px;
            margin-top: 2px;
            font-size: 12px;
            font-weight: 700;
            word-break: break-word;
        }

        .grid-table th,
        .grid-table td {
            height: 24px;
            text-align: center;
        }

        .grid-table td {
            font-weight: 700;
        }

        .left {
            text-align: left !important;
        }

        .signature-block {
            width: 400px;
            margin: 92px 0 0 auto;
        }

        .signature-line {
            border-top: 1px solid #000;
            padding-top: 8px;
            text-align: center;
            font-size: 13px;
            font-weight: 700;
        }

        .date-row {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            margin-top: 34px;
            font-size: 13px;
            font-weight: 700;
        }

        .date-row .date-fill {
            flex: 1;
            min-height: 18px;
            border-bottom: 1px solid #000;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="sheet">
        <section class="page">
            <div class="logo">
                <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" />
            </div>

            <h1 class="title">RESIDENT&rsquo;S INFORMATION SHEET</h1>

            <div class="top-grid">
                <div class="line-field">
                    <span class="line-label">&lt;Tower or Phase&gt;:</span>
                    <span class="line-value">{{ $text($subject->tower ?? '') }}</span>
                </div>
                <div class="line-field">
                    <span class="line-label">&lt;Unit No. or Block No.&gt;:</span>
                    <span class="line-value">{{ $text($subject->unit ?? '') }}</span>
                </div>
                <div class="line-field">
                    <span class="line-label">&lt;Parking or Lot No.&gt;:</span>
                    <span class="line-value">{{ $text($subject->parking ?? '') }}</span>
                </div>
            </div>

            <div class="checkbox-row">
                <div class="choice">
                    <span class="box">{{ $isOwner ? '✓' : '' }}</span>
                    <span>Owner</span>
                </div>
                <div class="choice">
                    <span class="box">{{ $isOwner ? '' : '✓' }}</span>
                    <span>Tenant</span>
                </div>
                <div class="line-field">
                    <span class="line-label">/ Contract Ends on:</span>
                    <span class="line-value">{{ $contractEnd }}</span>
                </div>
            </div>

            <h2 class="section-label">Resident&rsquo;s Data</h2>
            <table>
                <tr>
                    <td class="form-cell" style="width:14%;"><span class="cell-label">Title</span><span class="cell-value">{{ $text($subject->title ?? '') }}</span></td>
                    <td class="form-cell" style="width:25%;"><span class="cell-label">Last Name</span><span class="cell-value">{{ $text($subject->last ?? '') }}</span></td>
                    <td class="form-cell" style="width:32%;"><span class="cell-label">First Name</span><span class="cell-value">{{ $text($subject->first ?? '') }}</span></td>
                    <td class="form-cell" style="width:29%;"><span class="cell-label">Middle Name</span><span class="cell-value">{{ $text($subject->middle ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" style="width:27%;"><span class="cell-label">Birthdate (mm/dd/yyyy)</span><span class="cell-value">{{ $dateText($subject->birth ?? '') }}</span></td>
                    <td class="form-cell" style="width:12%;"><span class="cell-label">Gender</span><span class="cell-value">{{ $text($subject->gender ?? '') }}</span></td>
                    <td class="form-cell" style="width:13%;"><span class="cell-label">Civil Status</span><span class="cell-value">{{ $text($subject->civil ?? '') }}</span></td>
                    <td class="form-cell" style="width:19%;"><span class="cell-label">Nationality</span><span class="cell-value">{{ $text($subject->nationality ?? '') }}</span></td>
                    <td class="form-cell" style="width:29%;"><span class="cell-label">ACR No. (for foreigners)</span><span class="cell-value">{{ $text($subject->acr ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="2"><span class="cell-label">Company Name</span><span class="cell-value">{{ $text($subject->company ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Profession</span><span class="cell-value">{{ $text($subject->profession ?? '') }}</span></td>
                    <td class="form-cell"><span class="cell-label">Tax Identification No.</span><span class="cell-value">{{ $text($subject->tin ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="3"><span class="cell-label">Permanent Address</span><span class="cell-value">{{ $text($subject->permanent ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Preferred Mailing Address</span><span class="cell-value">{{ $text($subject->mailing ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="2"><span class="cell-label">Mobile Phone No.</span><span class="cell-value">{{ $text($subject->mobile ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Home Phone No.</span><span class="cell-value">{{ $text($subject->home ?? '') }}</span></td>
                    <td class="form-cell"><span class="cell-label">Work Phone No.</span><span class="cell-value">{{ $text($subject->work ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="3"><span class="cell-label">Personal E-mail Address</span><span class="cell-value">{{ $text($subject->emailPersonal ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Work E-mail Address</span><span class="cell-value">{{ $text($subject->emailWork ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="3"><span class="cell-label">Hobbies / Interests</span><span class="cell-value">{{ $text($subject->hobbies ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Sports</span><span class="cell-value">{{ $text($subject->sports ?? '') }}</span></td>
                </tr>
            </table>

            <h2 class="section-label">Spouse&rsquo;s Data</h2>
            <table>
                <tr>
                    <td class="form-cell" style="width:14%;"><span class="cell-label">Title</span><span class="cell-value">{{ $text($subject->spouseTitle ?? '') }}</span></td>
                    <td class="form-cell" style="width:25%;"><span class="cell-label">Last Name</span><span class="cell-value">{{ $text($subject->spouseLast ?? '') }}</span></td>
                    <td class="form-cell" style="width:32%;"><span class="cell-label">First Name</span><span class="cell-value">{{ $text($subject->spouseFirst ?? '') }}</span></td>
                    <td class="form-cell" style="width:29%;"><span class="cell-label">Middle Name</span><span class="cell-value">{{ $text($subject->spouseMiddle ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" style="width:27%;"><span class="cell-label">Birthdate (mm/dd/yyyy)</span><span class="cell-value">{{ $dateText($subject->spouseBirth ?? '') }}</span></td>
                    <td class="form-cell" style="width:12%;"><span class="cell-label">Gender</span><span class="cell-value">{{ $text($subject->spouseGender ?? '') }}</span></td>
                    <td class="form-cell" style="width:13%;"><span class="cell-label">Civil Status</span><span class="cell-value">{{ $text($subject->spouseCivil ?? '') }}</span></td>
                    <td class="form-cell" style="width:19%;"><span class="cell-label">Nationality</span><span class="cell-value">{{ $text($subject->spouseNationality ?? '') }}</span></td>
                    <td class="form-cell" style="width:29%;"><span class="cell-label">ACR No. (for foreigners)</span><span class="cell-value">{{ $text($subject->spouseACR ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="2"><span class="cell-label">Company Name</span><span class="cell-value">{{ $text($subject->spouseCompany ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Profession</span><span class="cell-value">{{ $text($subject->spouseProfession ?? '') }}</span></td>
                    <td class="form-cell"><span class="cell-label">Tax Identification No.</span><span class="cell-value">{{ $text($subject->spouseTIN ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="2"><span class="cell-label">Mobile Phone No.</span><span class="cell-value">{{ $text($subject->spouseMobile ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Home Phone No.</span><span class="cell-value">{{ $text($subject->spouseHome ?? '') }}</span></td>
                    <td class="form-cell"><span class="cell-label">Work Phone No.</span><span class="cell-value">{{ $text($subject->spouseWork ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="3"><span class="cell-label">Personal E-mail Address</span><span class="cell-value">{{ $text($subject->spouseEmailPersonal ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Work E-mail Address</span><span class="cell-value">{{ $text($subject->spouseEmailWork ?? '') }}</span></td>
                </tr>
                <tr>
                    <td class="form-cell" colspan="3"><span class="cell-label">Hobbies / Interests</span><span class="cell-value">{{ $text($subject->spouseHobbies ?? '') }}</span></td>
                    <td class="form-cell" colspan="2"><span class="cell-label">Sports</span><span class="cell-value">{{ $text($subject->spouseSports ?? '') }}</span></td>
                </tr>
            </table>

            <h2 class="section-label">Kids&rsquo; Information</h2>
            <table class="grid-table">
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
            <div class="logo">
                <img src="{{ asset('static/amaia_logo.png') }}" alt="Amaia Logo" />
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
                <div class="date-row">
                    <span>Date:</span>
                    <span class="date-fill">{{ $dateText(now()) }}</span>
                </div>
            </div>
        </section>
    </div>
</body>
</html>
