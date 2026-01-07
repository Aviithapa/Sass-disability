<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Purposal</title>
    <style>
        *,
        ::after,
        ::before {
            box-sizing: border-box;
        }

        html {
            font-size: 16px;
        }

        body {
            margin: 0;
            /* remove default margins */
            padding: 0;
            /* remove default padding */
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
                "Helvetica Neue", Arial, "Noto Sans", "Liberation Sans", sans-serif,
                "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol",
                "Noto Color Emoji";
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: #212529;
            text-align: left;
            background-color: #fff;
        }

        @page {
            margin: 0;
            /* no margins on the page */
        }

        @media print {
            body {
                margin: 0;
                padding: 10px 0;
            }
        }

        strong {
            font-weight: 700;
        }

        p {
            margin: 0 0 10px;
        }

        table {
            border-collapse: collapse;
            border-spacing: 0;
        }

        h4 {
            font-size: 1.2rem;
        }

        h4,
        h5,
        h6 {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        /** Define the header rules **/
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
        }

        header {
            height: 100px;
            /* example */
        }

        footer {
            height: 30px;
            background-color: #fc7d00;
        }



        header table {
            width: 100%;
        }

        header .logo {
            max-width: 200px;
            height: 70px;
        }

        header .line-top {
            border-bottom: 5px solid #104862;
            border-left: 5px solid transparent;
            margin-bottom: 2px;
        }

        header .line-bottom {
            border-bottom: 5px solid #46B1E1;
            border-left: 5px solid transparent;
        }

        .table {
            width: 100%;
            max-width: 100%;
            margin-bottom: 20px;
        }

        .table>caption+thead>tr:first-child>td,
        .table>caption+thead>tr:first-child>th,
        .table>colgroup+thead>tr:first-child>td,
        .table>colgroup+thead>tr:first-child>th,
        .table>thead:first-child>tr:first-child>td,
        .table>thead:first-child>tr:first-child>th {
            border-top: 0;
        }

        .table>thead>tr>th {
            vertical-align: bottom;
            border-bottom: 2px solid #ddd;
        }

        .table>tbody>tr>td,
        .table>tbody>tr>th,
        .table>tfoot>tr>td,
        .table>tfoot>tr>th,
        .table>thead>tr>td,
        .table>thead>tr>th {
            padding: 8px;
            line-height: 1.42857143;
            vertical-align: top;
            border-top: 1px solid #ddd;
        }

        h3.heading {
            text-align: center;
        }

        .report-table tr>th {
            background: #eeefef;
            line-height: 20px;
            text-transform: uppercase;
            font-size: 14px;
            text-align: center;
            width: 20%;
        }

        .report-table tr>td {
            font-size: 14px;
            text-align: left;
            width: 20%;
            text-align: center;
            vertical-align: middle !important;
        }

        .report-table tr>th:first-child,
        .report-table tr>td:first-child {
            margin-bottom: 0;
            text-align: left;
            width: 40%;
        }

        .report-table tbody>tr {
            border-bottom: 2px solid #888;
        }


        /** Define the footer rules **/
        footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
        }

        footer .copyright {
            background-color: #fc7d00;
            color: #ffffff;
            padding: 15px 0;
            text-align: center;
        }

        .container {
            width: 100%;
            min-height: 150px;
        }

        .section {
            width: 50%;
            float: left;
        }

        .section h6 {
            font-size: 16px;
            font-weight: bold;
            padding-bottom: 5px;
            margin-bottom: 20px;
            text-decoration: underline;
        }

        h1 {
            font-size: 20px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: bold;
        }

        h2 {
            font-size: 18px;
            margin-top: 20px;
            margin-bottom: 8px;
            padding-bottom: 3px;
        }

        h3 {
            font-size: 13px;
            margin-top: 15px;
            margin-bottom: 6px;
        }

        /* ---------- TEXT ---------- */
        p {
            margin: 6px 0;
            text-align: justify;
        }

        ul {
            margin: 6px 0 6px 18px;
        }

        ul li {
            margin-bottom: 4px;
        }

        /* ---------- TABLE ---------- */
        .cost-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 11px;
        }

        .cost-table th,
        .cost-table td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: top;
        }

        .cost-table th {
            background-color: #f2f2f2;
            text-align: left;
            font-weight: bold;
        }

        /* ---------- FOOTER / SIGNATURE ---------- */
        .signature {
            margin-top: 40px;
        }

        .signature strong {
            font-size: 12px;
        }

        .small {
            font-size: 11px;
        }

        /* ---------- LINKS ---------- */
        a {
            color: #000;
            text-decoration: none;
        }
    </style>

<body>
    <div>

    </div>
    <header>
        <table>
            <tr>
                <td width="30%">
                    <img src="{{ public_path('assets/images/left-logo.png') }}" alt="Company Logo"
                        style="height: 180px; width: auto;">
                </td>
                <td width="40%">

                </td>

                <td width="30%">
                    <img src="{{ public_path('assets/images/logo.png') }}" alt="Company Logo"
                        style="height: 200px; width: 150px;">
                </td>
            </tr>
        </table>
    </header>
    <footer>
        <div class="copyright">
        </div>
    </footer>
    <main>
        <div class="report-container">
            <div style="position: relative; width: 100%; height: 100%; page-break-after: always; text-align: center;">

                <!-- Container for vertical centering -->
                <div
                    style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; width: 80%;">

                    <h1 style="font-size: 26px; font-weight: bold; margin-bottom: 30px;">
                        Proposal for Record Management System of Persons with Disabilities
                    </h1>

                    <p style="font-size: 18px; margin-bottom: 10px; text-align: center;">
                        <strong>Submitted to:</strong> {{ $title }}
                    </p>

                    <p style="font-size: 18px; margin-bottom: 10px; text-align: center;">
                        <strong>Submitted by:</strong> Technical Ranshaini Pvt. Ltd.
                    </p>

                    <p style="font-size: 18px; text-align: center;">
                        <strong>Date:</strong> {{ $date }}
                    </p>

                </div>

            </div>

            <div class="container">


                <div style="page-break-after: always; padding: 140px 100px 100px;">

                    <h2>1. Introduction</h2>
                    <p>
                        {{ $title }} plays a vital role in ensuring inclusive governance and the
                        effective
                        delivery
                        of social protection services to persons with disabilities. Accurate record management and
                        timely
                        issuance
                        of official identity cards are essential to ensure transparency, accessibility, and equitable
                        service distribution.
                    </p>
                    <p>
                        This proposal presents a complete, customized digital solution for the Record Management System
                        of
                        Persons
                        with Disabilities, including software development, card printer integration, server
                        infrastructure,
                        and
                        long-term technical support. The proposed system aims to modernize data handling, improve
                        administrative
                        efficiency, and enhance service delivery at the municipal level.
                    </p>

                    <h2>2. Background & Problem Statement</h2>
                    <p>
                        Currently, disability records in many municipalities, rural municipalities are managed manually
                        or through
                        partially
                        digitized
                        systems. These approaches often result in:
                    </p>
                    <ul>
                        <li>Data duplication and inconsistency</li>
                        <li>Difficulty in searching and verifying records</li>
                        <li>Delays in issuing disability identity cards</li>
                        <li>Increased administrative workload</li>
                        <li>Risk of data loss and security concerns</li>
                    </ul>

                    <h2>3. Proposed Solution</h2>
                    <p>
                        We propose a complete end-to-end solution package consisting of:
                    </p>
                    <ul>
                        <li>A fully customized software system for managing disability records</li>
                        <li>Card printer supply and integration</li>
                        <li>Secure server hosting on a German-based data center</li>
                        <li>Training, maintenance, and long-term technical support</li>
                    </ul>
                </div>

                <div style="page-break-after: always; padding: 140px 100px 100px;">


                    <h2>4. Software Package Description</h2>
                    <p>
                        The proposed software system will be web-based, secure, and fully customized according to the
                        operational
                        needs of {{ $title }}.
                    </p>

                    <h3>Key Features</h3>
                    <ul>
                        <li>Digital registration and data digitization</li>
                        <li>Secure and structured data storage</li>
                        <li>Advanced search, filter, and record management</li>
                        <li>Custom ID card design and printing</li>
                        <li>Card printer integration</li>
                        <li>Role-based access control</li>
                        <li>Activity tracking and accountability</li>
                        <li>Encrypted storage, backups, and audit logs</li>
                    </ul>

                    <h2>5. Hardware Package (Card Printer)</h2>
                    <ul>
                        <li>Supply of professional-grade card printer</li>
                        <li>Installation and configuration</li>
                        <li>Integration with the software</li>
                        <li>Initial testing and operational support</li>
                    </ul>

                    <h2>6. Server Infrastructure (German-Based Server)</h2>
                    <ul>
                        <li>High data privacy standards</li>
                        <li>Reliable uptime and performance</li>
                        <li>Secure encrypted connections</li>
                        <li>Automated daily backups</li>
                    </ul>


                </div>
                <div style="page-break-after: always; padding: 140px 100px 100px;">
                    <h2>7. Key Benefits</h2>
                    <ul>
                        <li>Improved transparency and accountability</li>
                        <li>Faster and accurate service delivery</li>
                        <li>Centralized secure records</li>
                        <li>Reduced paperwork</li>
                        <li>Easy reporting and verification</li>
                    </ul>

                    <h2>8. Implementation Approach</h2>
                    <ul>
                        <li>Requirement analysis and design</li>
                        <li>Software development</li>
                        <li>Server setup and security</li>
                        <li>Printer integration</li>
                        <li>Training and handover</li>
                    </ul>

                    <h2>9. Costing Details (Estimated)</h2>

                    <table class="cost-table">
                        <thead>
                            <tr>
                                <th>S.N.</th>
                                <th>Cost Component</th>
                                <th>Description</th>
                                <th>Estimated Cost (NPR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Customized Software Development</td>
                                <td>Complete RMS solution with customization</td>
                                <td>3,50,000</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Card Printing Module</td>
                                <td>Card design & printer integration</td>
                                <td>1,50,000</td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Server Hosting (Annual)</td>
                                <td>German-based secure hosting</td>
                                <td>40,000</td>
                            </tr>
                            <tr>
                                <td>4</td>
                                <td>Security & Backup</td>
                                <td>Initial setup and hardening</td>
                                <td>20,000</td>
                            </tr>
                            <tr>
                                <td>5</td>
                                <td>Training & Handover</td>
                                <td>User training and documentation</td>
                                <td>Free</td>
                            </tr>
                            <tr>
                                <td>6</td>
                                <td>AMU (Annual)</td>
                                <td>Maintenance & updates</td>
                                <td>15% / year</td>
                            </tr>
                        </tbody>
                    </table>

                    <p>
                        <strong>Total Initial Implementation Cost:</strong> NPR 5,00,000 (including VAT)<br>
                        <strong>Annual Recurring Cost:</strong> NPR 1,12,000 (including 13% VAT)
                    </p>
                </div>
                <div style=" padding: 140px 100px 100px;">

                    <h2>10. Portfolio & Experience</h2>
                    <p>
                        Technical Ranshaini Pvt. Ltd. is a forward-thinking IT solutions company delivering innovative
                        and
                        scalable
                        digital services.
                    </p>

                    <ul>
                        <li>Legal Access & Consultancy</li>
                        <li>Shree Bindu</li>
                        <li>Nepal Pharmacy Council</li>
                        <li>Nepal Bar Council</li>
                    </ul>

                    <div class="signature">
                        <p>
                            Best regards,<br><br>
                        <h2>Rajendra Mouny</h2><br>
                        CEO<br>
                        Technical Ranshaini Pvt. Ltd.<br>
                        <span class="small">Website: http://technicalranshaini.com.np/</span>
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </main>
</body>

</html>
