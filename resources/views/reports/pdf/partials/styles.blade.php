body {
    direction: {{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }};
    font-family: dejavusans, sans-serif;
    text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
}

.pdf-report-header {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
}

.pdf-report-header td {
    border: 0;
    padding: 0;
    vertical-align: top;
}

.pdf-report-logo {
    width: 130px;
}

.pdf-report-logo img {
    height: auto;
}

.pdf-report-meta {
    color: #4b5563;
    font-size: 11px;
    line-height: 1.7;
}

.pdf-report-meta-label {
    font-weight: bold;
}

.pdf-report-divider {
    border: 0;
    border-top: 1px solid #d9dee8;
    margin: 10px 0 12px;
}

.pdf-report-title {
    margin: 0 0 14px;
    font-size: 20px;
    font-weight: bold;
    text-align: {{ app()->getLocale() === 'ar' ? 'right' : 'left' }};
}
