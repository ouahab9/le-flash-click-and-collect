<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Tablette magasin — Le Flash</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #f4f4f5;
            color: #18181b;
            font-family: Inter, ui-sans-serif, system-ui,
                -apple-system, BlinkMacSystemFont,
                "Segoe UI", sans-serif;
        }

        button,
        a {
            font: inherit;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .header {
            background: #111;
            color: white;
            padding: 22px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .brand {
            font-size: 25px;
            font-weight: 900;
        }

        .brand-subtitle {
            display: block;
            color: #999;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1.5px;
            margin-top: 4px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-link {
            padding: 11px 15px;
            border: 1px solid #444;
            border-radius: 9px;
            color: white;
            background: transparent;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
        }

        .header-link:hover {
            background: #292929;
        }

        .container {
            max-width: 1500px;
            margin: 0 auto;
            padding: 30px;
        }

        /* TITRE */

        .page-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 25px;
        }

        .page-heading h1 {
            font-size: 25px;
            font-weight: 900;
            margin: 0;
        }

        .page-heading p {
            color: #71717a;
            font-size: 13px;
            margin: 6px 0 0;
        }

        .refresh-area {
            text-align: right;
        }

        .refresh-button {
            border: 1px solid #e4e4e7;
            background: white;
            border-radius: 10px;
            padding: 12px 17px;
            font-size: 13px;
            font-weight: 800;
            cursor: pointer;
        }

        .refresh-button:hover {
            background: #e4e4e7;
        }

        .refresh-info {
            color: #71717a;
            font-size: 11px;
            margin-top: 6px;
        }

        /* MESSAGES */

        .message {
            padding: 16px 18px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 700;
        }

        .message.success {
            color: #166534;
            background: #dcfce7;
            border: 1px solid #bbf7d0;
        }

        .message.error {
            color: #991b1b;
            background: #fee2e2;
            border: 1px solid #fecaca;
        }

        /* STATISTIQUES */

        .stats {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-bottom: 28px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 13px;
            padding: 18px;
        }

        .stat-label {
            color: #71717a;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        .stat-number {
            font-size: 28px;
            font-weight: 900;
            margin-top: 8px;
        }

        .stat-orange {
            border-left: 4px solid #f97316;
        }

        .stat-blue {
            border-left: 4px solid #2563eb;
        }

        .stat-purple {
            border-left: 4px solid #8b5cf6;
        }

        .stat-green {
            border-left: 4px solid #16a34a;
        }

        .stat-red {
            border-left: 4px solid #dc2626;
        }

        /* SECTION */

        .section-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .section-heading h2 {
            font-size: 18px;
            font-weight: 900;
            margin: 0;
        }

        .section-count {
            color: #71717a;
            font-size: 12px;
            font-weight: 700;
        }

        /* COMMANDES */

        .orders-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .order-card {
            background: white;
            border: 1px solid #e4e4e7;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .03);
        }

        .order-card-header {
            padding: 19px 21px;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            border-bottom: 1px solid #eeeeee;
        }

        .order-number {
            font-size: 19px;
            font-weight: 900;
        }

        .order-date {
            color: #71717a;
            font-size: 12px;
            margin-top: 5px;
        }

        .order-status {
            display: inline-block;
            padding: 8px 11px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-pending {
            color: #c2410c;
            background: #fff7ed;
        }

        .status-accepted {
            color: #1d4ed8;
            background: #eff6ff;
        }

        .status-preparing {
            color: #6d28d9;
            background: #f5f3ff;
        }

        .status-ready {
            color: #15803d;
            background: #f0fdf4;
        }

        .order-card-body {
            padding: 20px 21px;
        }

        /* CLIENT */

        .customer-block {
            padding: 14px;
            background: #fafafa;
            border-radius: 10px;
            margin-bottom: 17px;
        }

        .customer-name {
            font-size: 16px;
            font-weight: 800;
        }

        .customer-phone {
            color: #71717a;
            font-size: 13px;
            margin-top: 5px;
        }

        /* RETRAIT */

        .pickup {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            border-radius: 10px;
            padding: 13px;
            margin-bottom: 18px;
        }

        .pickup-icon {
            font-size: 23px;
        }

        .pickup-label {
            color: #9a3412;
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .pickup-value {
            color: #7c2d12;
            font-size: 14px;
            font-weight: 900;
            margin-top: 3px;
        }

        /* PRODUITS */

        .products-title {
            font-size: 12px;
            font-weight: 900;
            text-transform: uppercase;
            color: #71717a;
            margin-bottom: 10px;
        }

        .product-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 11px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .product-row:last-child {
            border-bottom: 0;
        }

        .product-name {
            font-size: 13px;
            font-weight: 700;
        }

        .product-quantity {
            color: #71717a;
            font-size: 12px;
            margin-top: 3px;
        }

        .product-price {
            font-size: 13px;
            font-weight: 800;
            white-space: nowrap;
        }

        /* TOTAL */

        .order-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 2px solid #18181b;
            margin-top: 12px;
            padding-top: 15px;
        }

        .total-label {
            font-size: 13px;
            font-weight: 800;
        }

        .total-price {
            font-size: 22px;
            font-weight: 900;
        }

        /* PAIEMENT */

        .payment-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 17px;
            padding: 12px 14px;
            border-radius: 9px;
            background: #fafafa;
        }

        .payment-label {
            font-size: 12px;
            font-weight: 700;
            color: #52525b;
        }

        .payment-status {
            font-size: 11px;
            font-weight: 900;
            padding: 6px 9px;
            border-radius: 999px;
        }

        .payment-pending {
            color: #c2410c;
            background: #ffedd5;
        }

        .payment-paid {
            color: #15803d;
            background: #dcfce7;
        }

        /* ACTIONS */

        .actions {
            display: grid;
            gap: 10px;
            margin-top: 18px;
        }

        .action-button {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 56px;
            border: 0;
            border-radius: 10px;
            color: white;
            font-size: 14px;
            font-weight: 900;
            cursor: pointer;
            padding: 13px 15px;
            transition: opacity .15s, transform .15s;
        }

        .action-button:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .action-orange {
            background: #f97316;
        }

        .action-blue {
            background: #2563eb;
        }

        .action-purple {
            background: #7c3aed;
        }

        .action-green {
            background: #16a34a;
        }

        .action-dark {
            background: #18181b;
        }

        .action-secondary {
            background: #f4f4f5;
            color: #18181b;
            border: 1px solid #e4e4e7;
        }

        .helper-text {
            font-size: 11px;
            line-height: 1.5;
            color: #71717a;
            text-align: center;
            margin-top: 8px;
        }

        /* VIDE */

        .empty {
            background: white;
            border: 1px solid #e7e7e7;
            border-radius: 15px;
            padding: 65px 20px;
            text-align: center;
        }

        .empty-icon {
            font-size: 45px;
            margin-bottom: 15px;
        }

        .empty h3 {
            font-size: 19px;
            margin: 0;
        }

        .empty p {
            color: #71717a;
            font-size: 13px;
            margin-top: 8px;
        }

        .footer {
            padding: 30px;
            text-align: center;
            color: #a1a1aa;
            font-size: 11px;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {

            .stats {
                grid-template-columns: repeat(3, 1fr);
            }

        }

        @media (max-width: 900px) {

            .container {
                padding: 22px;
            }

            .orders-grid {
                grid-template-columns: 1fr;
            }

        }

        @media (max-width: 600px) {

            .header {
                padding: 17px;
            }

            .brand {
                font-size: 20px;
            }

            .header-link {
                padding: 9px;
                font-size: 10px;
            }

            .container {
                padding: 17px 12px;
            }

            .page-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-heading h1 {
                font-size: 21px;
            }

            .refresh-area {
                text-align: left;
            }

            .stats {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-number {
                font-size: 25px;
            }

            .order-card-header {
                padding: 16px;
            }

            .order-card-body {
                padding: 16px;
            }

            .order-number {
                font-size: 16px;
            }

        }

    </style>

</head>

<body>

<!-- HEADER -->

<header class="header">

    <div>

        <div class="brand">
            LE FLASH
        </div>

        <span class="brand-subtitle">
            TABLETTE DU MAGASIN
        </span>

    </div>

    <div class="header-right">

        <a
            href="{{ route('admin.orders.index') }}"
            class="header-link"
        >
            Administration
        </a>

        <form
            method="POST"
            action="{{ route('logout') }}"
        >

            @csrf

            <button type="submit" class="header-link">
                Déconnexion
            </button>

        </form>

    </div>

</header>


<!-- CONTENU -->

<main class="container">

    <!-- TITRE -->

    <div class="page-heading">

        <div>

            <h1>
                Gestion des commandes
            </h1>

            <p>
                Acceptez les commandes, préparez-les et encaissez au retrait.
            </p>

        </div>

        <div class="refresh-area">

            <button
                type="button"
                class="refresh-button"
                onclick="window.location.reload()"
            >
                ↻ Actualiser
            </button>

            <div class="refresh-info">
                Actualisation automatique toutes les 15 secondes
            </div>

        </div>

    </div>


    <!-- MESSAGES -->

    @if(session('success'))

        <div class="message success">
            ✓ {{ session('success') }}
        </div>

    @endif

    @if(session('error'))

        <div class="message error">
            {{ session('error') }}
        </div>

    @endif

    @if($errors->any())

        <div class="message error">

            @foreach($errors->all() as $error)

                <div>{{ $error }}</div>

            @endforeach

        </div>

    @endif


    <!-- STATISTIQUES -->

    <div class="stats">

        <div class="stat-card stat-orange">

            <div class="stat-label">
                À accepter
            </div>

            <div class="stat-number">
                {{ $counts['to_accept'] }}
            </div>

        </div>

        <div class="stat-card stat-blue">

            <div class="stat-label">
                Acceptées
            </div>

            <div class="stat-number">
                {{ $counts['accepted'] }}
            </div>

        </div>

        <div class="stat-card stat-purple">

            <div class="stat-label">
                En préparation
            </div>

            <div class="stat-number">
                {{ $counts['preparing'] }}
            </div>

        </div>

        <div class="stat-card stat-green">

            <div class="stat-label">
                Prêtes à retirer
            </div>

            <div class="stat-number">
                {{ $counts['ready'] }}
            </div>

        </div>

        <div class="stat-card stat-red">

            <div class="stat-label">
                Paiements à recevoir
            </div>

            <div class="stat-number">
                {{ $counts['payment_to_receive'] }}
            </div>

        </div>

    </div>


    <!-- LISTE DES COMMANDES -->

    <div class="section-heading">

        <h2>
            Commandes en cours
        </h2>

        <span class="section-count">
            {{ $orders->count() }} commande(s)
        </span>

    </div>


    @if($orders->isNotEmpty())

        <div class="orders-grid">

            @foreach($orders as $order)

                <article class="order-card">

                    <!-- EN-TÊTE -->

                    <div class="order-card-header">

                        <div>

                            <div class="order-number">
                                #{{ $order->order_number }}
                            </div>

                            <div class="order-date">

                                Reçue le

                                {{ $order->created_at->format('d/m/Y à H:i') }}

                            </div>

                        </div>

                        <div>

                            @switch($order->status)

                                @case('pending')

                                    <span class="order-status status-pending">
                                        Nouvelle commande
                                    </span>

                                    @break

                                @case('accepted')

                                    <span class="order-status status-accepted">
                                        Acceptée
                                    </span>

                                    @break

                                @case('preparing')

                                    <span class="order-status status-preparing">
                                        En préparation
                                    </span>

                                    @break

                                @case('ready')

                                    <span class="order-status status-ready">
                                        Prête à retirer
                                    </span>

                                    @break

                            @endswitch

                        </div>

                    </div>


                    <div class="order-card-body">

                        <!-- CLIENT -->

                        <div class="customer-block">

                            <div class="customer-name">
                                {{ $order->customer_name }}
                            </div>

                            <div class="customer-phone">
                                ☎ {{ $order->customer_phone }}
                            </div>

                        </div>


                        <!-- RETRAIT -->

                        <div class="pickup">

                            <div class="pickup-icon">
                                🕒
                            </div>

                            <div>

                                <div class="pickup-label">
                                    Retrait prévu
                                </div>

                                <div class="pickup-value">

                                    @if($order->pickupSlot)

                                        {{ $order->pickupSlot->date->format('d/m/Y') }}

                                        —

                                        {{ substr($order->pickupSlot->start_time, 0, 5) }}
                                        à
                                        {{ substr($order->pickupSlot->end_time, 0, 5) }}

                                    @else

                                        Créneau non renseigné

                                    @endif

                                </div>

                            </div>

                        </div>


                        <!-- PRODUITS -->

                        <div class="products-title">
                            Articles commandés
                        </div>

                        @forelse($order->items as $item)

                            <div class="product-row">

                                <div>

                                    <div class="product-name">
                                        {{ $item->product_name }}
                                    </div>

                                    <div class="product-quantity">
                                        Quantité : {{ $item->quantity }}
                                    </div>

                                </div>

                                <div class="product-price">

                                    {{ number_format(
                                        $item->total_price,
                                        2,
                                        ',',
                                        ' '
                                    ) }} €

                                </div>

                            </div>

                        @empty

                            <div class="helper-text">
                                Aucun produit enregistré.
                            </div>

                        @endforelse


                        <!-- TOTAL -->

                        <div class="order-total">

                            <span class="total-label">
                                TOTAL
                            </span>

                            <span class="total-price">
                                {{ number_format(
                                    $order->total,
                                    2,
                                    ',',
                                    ' '
                                ) }} €
                            </span>

                        </div>


                        <!-- PAIEMENT -->

                        <div class="payment-box">

                            <span class="payment-label">
                                État du paiement
                            </span>

                            @if($order->payment_status === 'paid')

                                <span class="payment-status payment-paid">
                                    ✓ Payée
                                </span>

                            @else

                                <span class="payment-status payment-pending">
                                    À régler au retrait
                                </span>

                            @endif

                        </div>


                        <!-- ACTIONS -->

                        <div class="actions">

                            <!-- NOUVELLE COMMANDE -->

                            @if($order->status === 'pending')

                                <form
                                    method="POST"
                                    action="{{ route('admin.tablet.update', $order) }}"
                                    onsubmit="return confirm('Accepter cette commande ?');"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="accept_order"
                                    >

                                    <button
                                        type="submit"
                                        class="action-button action-orange"
                                    >
                                        ✓ Accepter la commande
                                    </button>

                                </form>

                            <!-- COMMANDE ACCEPTÉE -->

                            @elseif($order->status === 'accepted')

                                <form
                                    method="POST"
                                    action="{{ route('admin.tablet.update', $order) }}"
                                    onsubmit="return confirm('Commencer la préparation de cette commande ?');"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="start_preparing"
                                    >

                                    <button
                                        type="submit"
                                        class="action-button action-blue"
                                    >
                                        Commencer la préparation
                                    </button>

                                </form>

                            <!-- EN PRÉPARATION -->

                            @elseif($order->status === 'preparing')

                                <form
                                    method="POST"
                                    action="{{ route('admin.tablet.update', $order) }}"
                                    onsubmit="return confirm('Confirmer que la commande est prête à retirer ?');"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="mark_ready"
                                    >

                                    <button
                                        type="submit"
                                        class="action-button action-green"
                                    >
                                        ✓ Commande prête à retirer
                                    </button>

                                </form>

                            <!-- COMMANDE PRÊTE -->

                            @elseif($order->status === 'ready' && $order->payment_status === 'pending')

                                <p class="helper-text">
                                    Le client règle sa commande au magasin lors du retrait.
                                    Encaissez-le avant de confirmer le paiement.
                                </p>

                                <form
                                    method="POST"
                                    action="{{ route('admin.tablet.update', $order) }}"
                                    onsubmit="return confirm('Confirmer que le client a bien payé {{ number_format($order->total, 2, ',', ' ') }} € ?');"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="mark_paid"
                                    >

                                    <button
                                        type="submit"
                                        class="action-button action-orange"
                                    >
                                        💳 Confirmer le paiement reçu
                                    </button>

                                </form>

                            <!-- PAIEMENT REÇU -->

                            @elseif($order->status === 'ready' && $order->payment_status === 'paid')

                                <form
                                    method="POST"
                                    action="{{ route('admin.tablet.update', $order) }}"
                                    onsubmit="return confirm('Confirmer que le client a bien récupéré sa commande ?');"
                                >

                                    @csrf
                                    @method('PATCH')

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="mark_picked_up"
                                    >

                                    <button
                                        type="submit"
                                        class="action-button action-dark"
                                    >
                                        ✓ Confirmer le retrait
                                    </button>

                                </form>

                            @endif


                            <!-- DÉTAIL -->

                            <a
                                href="{{ route('admin.orders.show', ['order' => $order]) }}"
                                class="action-button action-secondary"
                            >
                                Voir le détail de la commande
                            </a>

                        </div>

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <div class="empty">

            <div class="empty-icon">
                ✓
            </div>

            <h3>
                Aucune commande en cours
            </h3>

            <p>
                Les nouvelles commandes apparaîtront ici automatiquement.
            </p>

        </div>

    @endif

</main>


<footer class="footer">
    LE FLASH — Interface de gestion du magasin
</footer>


<!-- ACTUALISATION AUTOMATIQUE -->

<script>

    setInterval(function () {

        if (document.visibilityState === 'visible') {
            window.location.reload();
        }

    }, 15000);

</script>

</body>

</html>
