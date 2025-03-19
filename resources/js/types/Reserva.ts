import { LaravelObject } from "./LaravelObject";
import { Movible, MovibleForm } from "./Movible";
import { defaultMovimientoForm, MovimientoForm } from "./Movimiento";

export interface Reserva extends Movible, LaravelObject {
    nombre: string;
    fecha: string;
}

export interface ReservaForm extends MovibleForm {
    [key: string]: any;
    nombre: string;
    fecha: string;
}

export function defaultReservaForm(): ReservaForm {
    return {
        movible_type: "Reserva",
        nombre: "",
        fecha: "",
    };
}