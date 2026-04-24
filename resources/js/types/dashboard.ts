/**
 * Dashboard data structures and types
 */

export type AppointmentStatus = 'booked' | 'completed' | 'cancelled' | 'pending';

export interface AppointmentTrendData {
  date: string;
  count: number;
}

export interface StatusBreakdownData {
  status: AppointmentStatus;
  count: number;
  percentage: number;
}

export interface TopBarbersData {
  id: number;
  name: string;
  appointmentCount: number;
}

export interface RevenueTrendData {
  date: string;
  revenue: number;
}

export interface SatisfactionMetric {
  rating: number;
  totalReviews: number;
  percentage: number;
}

export interface PeakHourData {
  hour: string;
  count: number;
}

export interface DashboardStats {
  total: number;
  unique_customers: number;
}

export interface AdminDashboardProps {
  appointments: Array<{
    id: number;
    user_name: string;
    user_email: string;
    barber_name: string;
    appointment_date: string;
    start_time: string;
    status: string;
  }>;
  weeklyStats: DashboardStats;
  monthlyStats: DashboardStats;
  appointmentTrend: AppointmentTrendData[];
  statusBreakdown: StatusBreakdownData[];
  topBarbers: TopBarbersData[];
  revenueTrend: RevenueTrendData[];
}

export interface BarberDashboardProps {
  appointments: Array<{
    id: number;
    customer_name: string;
    customer_email: string;
    appointment_date: string;
    start_time: string;
    status: string;
  }>;
  weeklyStats: DashboardStats;
  monthlyStats: DashboardStats;
  appointmentTrend: AppointmentTrendData[];
  statusBreakdown: StatusBreakdownData[];
  satisfaction: SatisfactionMetric;
  peakHours: PeakHourData[];
  revenueTrend: RevenueTrendData[];
}
