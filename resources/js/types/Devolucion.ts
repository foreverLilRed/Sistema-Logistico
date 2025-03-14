import { LaravelObject } from "./LaravelObject";
import { Movible } from "./Movible";
import { Reserva } from "./Reserva";

export interface Devolucion extends Movible, LaravelObject {
    motivo: Text;
    reserva: Reserva;
    observaciones?: Text;
    fecha_devolucion: string;
}

export interface DevolucionForm extends Movible {
    [key: string]: any;
    motivo: string;
    reserva_id: number;
    observaciones?: string;
    fecha_devolucion: string;
}

export function defaultDevolucionForm(): DevolucionForm {
    return {
        motivo: "",
        reserva_id: 0,
        observaciones: undefined,
        fecha_devolucion: ""
    };
}