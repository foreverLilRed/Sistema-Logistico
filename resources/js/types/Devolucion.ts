import { LaravelObject } from "./LaravelObject";
import { Movible, MovibleForm } from "./Movible";
import { defaultMovimientoForm, MovimientoForm } from "./Movimiento";
import { Reserva } from "./Reserva";

export interface Devolucion extends Movible, LaravelObject {
    motivo: Text;
    reserva: Reserva;
    observaciones?: Text;
    fecha_devolucion: string;
}

export interface DevolucionForm extends MovibleForm {
    [key: string]: any;
    motivo: string;
    reserva_id: number;
    observaciones?: string;
    fecha_devolucion: string;
}

export function defaultDevolucionForm(): DevolucionForm {
    return {
        movible_type: "Devolucion",
        motivo: "",
        reserva_id: 0,
        observaciones: "",
        fecha_devolucion: "",
    };
}