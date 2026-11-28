<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha Técnica #{{ $menuItem->code }}</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'DejaVu Sans', Arial, sans-serif;
      font-size: 11px;
      color: #1a1a1a;
      background: #ffffff;
      line-height: 1.4;
    }

    /* ── PAGE ── */
    .page {
      padding: 32px 36px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ── HEADER ── */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 24px;
      padding-bottom: 20px;
      border-bottom: 2px solid #0E7C7B;
    }

    .header-brand {}
    .brand-name {
      font-size: 20px;
      font-weight: 700;
      color: #0E7C7B;
      letter-spacing: -0.5px;
    }
    .brand-sub {
      font-size: 10px;
      color: #666;
      margin-top: 2px;
    }

    .header-doc {
      text-align: right;
    }
    .doc-title {
      font-size: 14px;
      font-weight: 700;
      color: #1a1a1a;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .doc-code {
      font-size: 13px;
      font-weight: 600;
      color: #0E7C7B;
      font-family: 'Courier New', monospace;
      margin-top: 2px;
    }
    .doc-date {
      font-size: 10px;
      color: #666;
      margin-top: 3px;
    }

    /* ── STATUS BADGE ── */
    .status-row {
      display: flex;
      justify-content: flex-end;
      margin-bottom: 16px;
    }
    .badge {
      display: inline-block;
      padding: 4px 12px;
      border-radius: 4px;
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .badge-active   { background: #ECFDF5; color: #059669; border: 1px solid #6EE7B7; }
    .badge-inactive { background: #F3F4F6; color: #6B7280; border: 1px solid #D1D5DB; }

    /* ── SECTION ── */
    .section {
      margin-bottom: 20px;
    }
    .section-title {
      font-size: 9px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.8px;
      color: #0E7C7B;
      margin-bottom: 8px;
      padding-bottom: 4px;
      border-bottom: 1px solid #E0F2F1;
    }

    .info-label {
      font-size: 9px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #6B7280;
      margin-bottom: 2px;
    }
    .info-value {
      font-size: 11px;
      font-weight: 500;
      color: #1a1a1a;
    }

    /* two-col and three-col layout via table */
    table.layout {
      width: 100%;
      border-collapse: collapse;
    }
    table.layout td {
      vertical-align: top;
      padding: 0 6px;
    }
    table.layout td:first-child { padding-left: 0; }
    table.layout td:last-child  { padding-right: 0; }

    /* ── ITEM CARD ── */
    .item-card {
      display: table;
      width: 100%;
    }
    .item-photo-cell {
      display: table-cell;
      width: 110px;
      vertical-align: top;
    }
    .item-photo {
      width: 100px;
      height: 100px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid #E5E7EB;
    }
    .item-info-cell {
      display: table-cell;
      vertical-align: top;
      padding-left: 16px;
    }
    .item-name {
      font-size: 16px;
      font-weight: 700;
      color: #111827;
      margin-bottom: 4px;
    }
    .item-category {
      font-size: 10px;
      color: #0E7C7B;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.4px;
      margin-bottom: 6px;
    }
    .item-desc {
      font-size: 11px;
      color: #374151;
      line-height: 1.6;
      margin-bottom: 8px;
    }
    .item-meta {
      display: table;
      width: 100%;
      margin-top: 4px;
    }
    .item-meta-cell {
      display: table-cell;
      padding-right: 18px;
    }
    .item-meta-label {
      font-size: 9px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #6B7280;
    }
    .item-meta-value {
      font-size: 12px;
      font-weight: 600;
      color: #111827;
      margin-top: 2px;
    }

    /* ── INGREDIENTS TABLE ── */
    .products-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 4px;
    }
    .products-table thead tr {
      background: #0E7C7B;
    }
    .products-table thead th {
      padding: 7px 10px;
      font-size: 9px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #ffffff;
      text-align: left;
    }
    .products-table thead th.right { text-align: right; }
    .products-table thead th.center { text-align: center; }

    .products-table tbody tr {
      border-bottom: 1px solid #E5E7EB;
    }
    .products-table tbody tr:nth-child(even) {
      background: #F9FAFB;
    }
    .products-table tbody td {
      padding: 7px 10px;
      font-size: 11px;
      color: #374151;
      vertical-align: middle;
    }
    .products-table tbody td.right  { text-align: right; }
    .products-table tbody td.center { text-align: center; }
    .products-table tbody td.mono   { font-family: 'Courier New', monospace; }

    .product-name { font-weight: 600; color: #111827; }

    .qty-badge {
      display: inline-block;
      background: #EAF5F5;
      color: #0E7C7B;
      border: 1px solid #A8D8D8;
      border-radius: 3px;
      padding: 1px 7px;
      font-size: 11px;
      font-weight: 600;
      font-family: 'Courier New', monospace;
    }

    /* ── SUMMARY BOX ── */
    .summary-box {
      border: 1px solid #E5E7EB;
      border-radius: 6px;
      overflow: hidden;
      margin-top: 4px;
    }
    .summary-row td {
      padding: 6px 12px;
      border-bottom: 1px solid #E5E7EB;
      vertical-align: middle;
    }
    .summary-row:last-child td { border-bottom: none; }
    .summary-row.total td { background: #0E7C7B; }
    .summary-label { font-size: 10px; color: #6B7280; }
    .summary-value { font-size: 11px; font-weight: 600; color: #111827; text-align: right; font-family: 'Courier New', monospace; }
    .summary-row.total .summary-label { color: #ffffff; font-size: 11px; font-weight: 600; }
    .summary-row.total .summary-value { color: #ffffff; font-size: 13px; }

    /* ── FOOTER ── */
    .footer {
      margin-top: auto;
      padding-top: 16px;
      border-top: 1px solid #E5E7EB;
      display: table;
      width: 100%;
    }
    .footer td {
      display: table-cell;
      vertical-align: middle;
    }

    /* ── UTILS ── */
    .text-muted { color: #6B7280; }
    .text-center { text-align: center; }
  </style>
</head>
<body>
<div class="page">

  {{-- ── HEADER ── --}}
  <div class="header">
    <div class="header-brand">
      <div class="brand-name">{{ $restaurant->name ?? 'RestoERP' }}</div>
      @if($restaurant->address ?? null)
        <div class="brand-sub">{{ $restaurant->address->street }}, {{ $restaurant->address->number }} - {{ $restaurant->address->neighborhood }}</div>
      @endif
      @if($restaurant->corporate_registration ?? null)
        <div class="brand-sub">CNPJ: {{ $restaurant->corporate_registration }}</div>
      @endif
    </div>
    <div class="header-doc">
      <div class="doc-title">Ficha Técnica</div>
      <div class="doc-code">#{{ $menuItem->code }}</div>
      <div class="doc-date">
        Emitido em {{ now()->format('d/m/Y \à\s H:i') }}
      </div>
    </div>
  </div>

  {{-- ── STATUS ── --}}
  <div class="status-row">
    <span class="badge {{ $menuItem->is_active ? 'badge-active' : 'badge-inactive' }}">
      {{ $menuItem->is_active ? 'Ativo' : 'Inativo' }}
    </span>
  </div>

  {{-- ── ITEM DO MENU ── --}}
  <div class="section">
    <div class="section-title">Item do menu</div>
    <div class="item-card">
      <div class="item-photo-cell">
        <img class="item-photo" src="{{ $menuItem->image }}" alt="{{ $menuItem->name }}">
      </div>
      <div class="item-info-cell">
        <div class="item-category">{{ $menuItem->category->name ?? '' }}</div>
        <div class="item-name">{{ $menuItem->name }}</div>
        <div class="item-desc">{{ $menuItem->description }}</div>
        <div class="item-meta">
          <div class="item-meta-cell">
            <div class="item-meta-label">Preço de venda</div>
            <div class="item-meta-value">R$ {{ number_format($menuItem->price, 2, ',', '.') }}</div>
          </div>
          <div class="item-meta-cell">
            <div class="item-meta-label">Serve</div>
            <div class="item-meta-value">{{ $menuItem->for_quantity_of_person }} pessoa(s)</div>
          </div>
          @if($menuItem->cooking_time)
          <div class="item-meta-cell">
            <div class="item-meta-label">Tempo de preparo</div>
            <div class="item-meta-value">{{ \Carbon\Carbon::parse($menuItem->cooking_time)->format('H:i') }}</div>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  {{-- ── INGREDIENTES ── --}}
  <div class="section">
    <div class="section-title">Composição de ingredientes</div>
    <table class="products-table">
      <thead>
        <tr>
          <th style="width: 30px">#</th>
          <th>Ingrediente</th>
          <th class="center" style="width: 100px">Quantidade</th>
          <th class="right" style="width: 110px">Custo</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $index => $entry)
          @php $sheet = $entry['sheet']; @endphp
          <tr>
            <td class="center text-muted">{{ $index + 1 }}</td>
            <td>
              <div class="product-name">{{ $sheet->product->name ?? '' }}</div>
            </td>
            <td class="center">
              <span class="qty-badge">{{ number_format($sheet->quantity, 0, ',', '.') }} {{ $sheet->product->category->unit_measure?->technicalSheetLabel() }}</span>
            </td>
            <td class="right mono">
              R$ {{ number_format($entry['cost'], 2, ',', '.') }}
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="4" class="text-center text-muted" style="padding: 16px;">
              Nenhum ingrediente cadastrado nesta ficha técnica.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- ── RESUMO ── --}}
  <div class="section">
    <table class="layout">
      <tr>
        <td style="width: 60%"></td>
        <td style="width: 40%">
          <div class="summary-box">
            <table width="100%" cellspacing="0" cellpadding="0">
              <tr class="summary-row">
                <td style="background: #F9FAFB;">
                  <span class="summary-label">Custo total dos ingredientes</span>
                </td>
                <td style="text-align: right;">
                  <span class="summary-value">R$ {{ number_format($totalCost, 2, ',', '.') }}</span>
                </td>
              </tr>
              <tr class="summary-row total">
                <td>
                  <span style="color: #fff; font-size: 11px; font-weight: 600;">Margem de lucro</span>
                </td>
                <td style="text-align: right;">
                  <span style="color: #fff; font-size: 13px; font-weight: 700; font-family: 'Courier New', monospace;">
                    {{ $marge }}%
                  </span>
                </td>
              </tr>
            </table>
          </div>
        </td>
      </tr>
    </table>
  </div>

  {{-- ── FOOTER ── --}}
  <div class="footer" style="margin-top: 24px; padding-top: 12px; border-top: 1px solid #E5E7EB;">
    <table width="100%">
      <tr>
        <td>
          <span style="font-size: 9px; color: #9CA3AF;">
            Documento gerado em {{ now()->format('d/m/Y \à\s H:i') }} · {{ $restaurant->name ?? 'RestoERP' }}
          </span>
        </td>
        <td style="text-align: right;">
          <span style="font-size: 9px; color: #9CA3AF;">
            Ficha técnica <span style="color: #0E7C7B; font-weight: 600;">#{{ $menuItem->code }}</span>
          </span>
        </td>
      </tr>
    </table>
  </div>

</div>
</body>
</html>
