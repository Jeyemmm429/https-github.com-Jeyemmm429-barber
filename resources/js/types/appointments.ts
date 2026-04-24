export type Barber = {
    id: number;
    name: string;
};

export type Appointment = {
    id?: number;
    barber: Barber;
    user_id: number;
    appointment_date: string;
    start_time: string;
    status?: string;
};

export type ScheduleDay = {
    value: string;
    label: string;
};
