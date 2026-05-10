<?php

declare(strict_types=1);

namespace App\TenantManagement\Plan\Domain\Enum;

enum PlanFeature: string
{
    // Core — disponibles en todos los planes
    case DigitalMenu = 'digital_menu';
    case OrderManagement = 'order_management';
    case BasicPos = 'basic_pos';

    // Intermedios
    case EmployeeManagement = 'employee_management';
    case InventoryManagement = 'inventory_management';
    case Reservations = 'reservations';
    case SplitBill = 'split_bill';
    case PartialPayments = 'partial_payments';

    // Avanzados
    case MultiBranch = 'multi_branch';
    case AdvancedPos = 'advanced_pos';
    case Delivery = 'delivery';
    case AnalyticsBasic = 'analytics_basic';
    case AnalyticsAdvanced = 'analytics_advanced';
    case CustomBranding = 'custom_branding';
    case ApiAccess = 'api_access';
    case PrioritySupport = 'priority_support';

    public function label(): string
    {
        return match ($this) {
            self::DigitalMenu => 'Menú Digital',
            self::OrderManagement => 'Gestión de Pedidos',
            self::BasicPos => 'Caja Básica',
            self::EmployeeManagement => 'Gestión de Empleados',
            self::InventoryManagement => 'Gestión de Inventario',
            self::Reservations => 'Reservas',
            self::SplitBill => 'División de Cuenta',
            self::PartialPayments => 'Pagos Parciales',
            self::MultiBranch => 'Multi-Sucursal',
            self::AdvancedPos => 'Caja Avanzada / Facturación Fiscal',
            self::Delivery => 'Delivery',
            self::AnalyticsBasic => 'Analíticas Básicas',
            self::AnalyticsAdvanced => 'Analíticas Avanzadas',
            self::CustomBranding => 'Marca Personalizada',
            self::ApiAccess => 'Acceso a API',
            self::PrioritySupport => 'Soporte Prioritario',
        };
    }

    /**
     * Features que requieren maxBranches > 1.
     * Útil para validar consistencia al crear/editar un plan.
     */
    public function requiresMultiBranch(): bool
    {
        return $this === self::MultiBranch;
    }

    /** @return string[] */
    public static function values(): array
    {
        return array_map(
            static fn (self $feature): string => $feature->value,
            self::cases(),
        );
    }
}
