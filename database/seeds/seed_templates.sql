USE barangay_app;

-- Template 1: Barangay Clearance
INSERT INTO document_templates (name, description, html_content) VALUES (
'Barangay Clearance',
'Standard barangay clearance certificate for residents',
'<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 40px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }
        .header h1 {
            margin: 20px 0;
            font-size: 24px;
            text-decoration: underline;
        }
        .content {
            margin: 30px 0;
            text-align: justify;
        }
        .signature-section {
            margin-top: 80px;
            text-align: right;
        }
        .signature-line {
            display: inline-block;
            border-top: 1px solid #000;
            width: 250px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Republic of the Philippines</h2>
        <h3>Province of {{province}}</h3>
        <h3>Municipality of {{municipality}}</h3>
        <h3>Barangay {{barangay}}</h3>
        <h1>BARANGAY CLEARANCE</h1>
    </div>

    <div class="content">
        <p><strong>TO WHOM IT MAY CONCERN:</strong></p>
        
        <p style="text-indent: 50px;">
            This is to certify that <strong>{{first_name}} {{middle_name}} {{last_name}} {{suffix}}</strong>, 
            of legal age, {{gender}}, born on <strong>{{birthdate}}</strong>, is a bonafide resident of 
            <strong>{{barangay}}, {{municipality}}, {{province}}</strong>.
        </p>
        
        <p style="text-indent: 50px;">
            This is to certify further that the above-named person is known to be of good moral character 
            and has no derogatory record on file in this barangay.
        </p>
        
        <p style="text-indent: 50px;">
            This clearance is issued upon the request of the interested party for 
            <strong><em>{{purpose}}</em></strong> and for whatever legal purpose it may serve.
        </p>
        
        <p style="text-indent: 50px;">
            Issued this <strong>{{issued_on}}</strong> at Barangay {{barangay}}, {{municipality}}, {{province}}.
        </p>
    </div>

    <div class="signature-section">
        <div class="signature-line">
            <p><strong>{{issued_by}}</strong></p>
            <p>Barangay Captain</p>
        </div>
    </div>
</body>
</html>
');

-- Template 2: Certificate of Residency
INSERT INTO document_templates (name, description, html_content) VALUES (
'Certificate of Residency',
'Certificate confirming residency in the barangay',
'<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 40px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }
        .header h1 {
            margin: 20px 0;
            font-size: 24px;
            text-decoration: underline;
        }
        .content {
            margin: 30px 0;
            text-align: justify;
        }
        .signature-section {
            margin-top: 80px;
            text-align: right;
        }
        .signature-line {
            display: inline-block;
            border-top: 1px solid #000;
            width: 250px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Republic of the Philippines</h2>
        <h3>Province of {{province}}</h3>
        <h3>Municipality of {{municipality}}</h3>
        <h3>Barangay {{barangay}}</h3>
        <h1>CERTIFICATE OF RESIDENCY</h1>
    </div>

    <div class="content">
        <p><strong>TO WHOM IT MAY CONCERN:</strong></p>
        
        <p style="text-indent: 50px;">
            This is to certify that <strong>{{first_name}} {{middle_name}} {{last_name}} {{suffix}}</strong>, 
            {{gender}}, born on <strong>{{birthdate}}</strong>, is a bonafide resident of 
            <strong>{{barangay}}, {{municipality}}, {{province}}</strong> since <strong>{{residence_since}}</strong>.
        </p>
        
        <p style="text-indent: 50px;">
            This certification is issued upon the request of the above-named person for 
            <strong><em>{{purpose}}</em></strong> and for whatever legal purpose it may serve.
        </p>
        
        <p style="text-indent: 50px;">
            Issued this <strong>{{issued_on}}</strong> at Barangay {{barangay}}, {{municipality}}, {{province}}.
        </p>
    </div>

    <div class="signature-section">
        <div class="signature-line">
            <p><strong>{{issued_by}}</strong></p>
            <p>Barangay Captain</p>
        </div>
    </div>
</body>
</html>
');

-- Template 3: Certificate of Indigency
INSERT INTO document_templates (name, description, html_content) VALUES (
'Certificate of Indigency',
'Certificate for indigent residents requiring assistance',
'<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 40px;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
        }
        .header h3 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }
        .header h1 {
            margin: 20px 0;
            font-size: 24px;
            text-decoration: underline;
        }
        .content {
            margin: 30px 0;
            text-align: justify;
        }
        .signature-section {
            margin-top: 80px;
            text-align: right;
        }
        .signature-line {
            display: inline-block;
            border-top: 1px solid #000;
            width: 250px;
            text-align: center;
            margin-top: 50px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Republic of the Philippines</h2>
        <h3>Province of {{province}}</h3>
        <h3>Municipality of {{municipality}}</h3>
        <h3>Barangay {{barangay}}</h3>
        <h1>CERTIFICATE OF INDIGENCY</h1>
    </div>

    <div class="content">
        <p><strong>TO WHOM IT MAY CONCERN:</strong></p>
        
        <p style="text-indent: 50px;">
            This is to certify that <strong>{{first_name}} {{middle_name}} {{last_name}} {{suffix}}</strong>, 
            {{gender}}, born on <strong>{{birthdate}}</strong>, is a bonafide resident of 
            <strong>{{barangay}}, {{municipality}}, {{province}}</strong>.
        </p>
        
        <p style="text-indent: 50px;">
            This is to certify further that the above-named person belongs to an indigent family 
            and is in need of financial assistance for <strong><em>{{purpose}}</em></strong>.
        </p>
        
        <p style="text-indent: 50px;">
            This certification is being issued upon the request of the interested party for 
            whatever legal purpose it may serve.
        </p>
        
        <p style="text-indent: 50px;">
            Issued this <strong>{{issued_on}}</strong> at Barangay {{barangay}}, {{municipality}}, {{province}}.
        </p>
    </div>

    <div class="signature-section">
        <div class="signature-line">
            <p><strong>{{issued_by}}</strong></p>
            <p>Barangay Captain</p>
        </div>
    </div>
</body>
</html>
');

