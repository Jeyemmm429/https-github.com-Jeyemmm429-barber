/**
 * Chart color utilities with Tailwind theme integration
 * Supports dark mode via CSS variables
 */

export const chartColors = {
  // Primary palette
  primary: {
    50: '#eff6ff',
    100: '#dbeafe',
    200: '#bfdbfe',
    300: '#93c5fd',
    400: '#60a5fa',
    500: '#3b82f6',
    600: '#2563eb',
    700: '#1d4ed8',
    800: '#1e40af',
    900: '#1e3a8a',
  },
  // Status colors
  success: {
    light: '#86efac',
    main: '#22c55e',
    dark: '#16a34a',
  },
  warning: {
    light: '#fbbf24',
    main: '#f59e0b',
    dark: '#d97706',
  },
  danger: {
    light: '#fca5a5',
    main: '#ef4444',
    dark: '#dc2626',
  },
  info: {
    light: '#a5f3fc',
    main: '#06b6d4',
    dark: '#0891b2',
  },
  pending: {
    light: '#fed7aa',
    main: '#fb923c',
    dark: '#ea580c',
  },
};

/**
 * Get chart colors with dark mode support
 */
export const getChartColors = () => {
  const isDark = document.documentElement.classList.contains('dark');

  return {
    // Primary colors for charts
    primary: isDark ? chartColors.primary[400] : chartColors.primary[600],
    secondary: isDark ? chartColors.primary[300] : chartColors.primary[500],
    
    // Status colors
    success: chartColors.success.main,
    warning: chartColors.warning.main,
    danger: chartColors.danger.main,
    info: chartColors.info.main,
    pending: chartColors.pending.main,
    
    // Utility
    border: isDark ? '#475569' : '#e2e8f0',
    text: isDark ? '#e2e8f0' : '#1e293b',
    textSecondary: isDark ? '#94a3b8' : '#64748b',
    background: isDark ? '#1e293b' : '#ffffff',
  };
};

/**
 * Default chart options with Tailwind styling
 */
export const defaultChartOptions = {
  responsive: true,
  maintainAspectRatio: true,
  plugins: {
    legend: {
      display: true,
      position: 'top' as const,
      labels: {
        usePointStyle: true,
        padding: 12,
        font: {
          size: 12,
          family: 'system-ui, -apple-system, sans-serif',
        },
      },
    },
    tooltip: {
      backgroundColor: 'rgba(0, 0, 0, 0.8)',
      padding: 12,
      titleFont: {
        size: 12,
        weight: 'bold' as const,
      },
      bodyFont: {
        size: 11,
      },
      cornerRadius: 4,
    },
  },
  scales: {
    x: {
      grid: {
        drawBorder: false,
        color: getChartColors().border,
      },
      ticks: {
        color: getChartColors().textSecondary,
        font: {
          size: 11,
        },
      },
    },
    y: {
      grid: {
        color: getChartColors().border,
        drawBorder: false,
      },
      ticks: {
        color: getChartColors().textSecondary,
        font: {
          size: 11,
        },
      },
    },
  },
};

/**
 * Gradient colors for area charts
 */
export const getGradientColor = (ctx: CanvasRenderingContext2D, color: string) => {
  const gradient = ctx.createLinearGradient(0, 0, 0, 400);
  gradient.addColorStop(0, `${color}33`); // 20% opacity
  gradient.addColorStop(1, `${color}00`); // 0% opacity
  return gradient;
};
