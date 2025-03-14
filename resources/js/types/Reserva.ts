import { LaravelObject } from "./LaravelObject";
import { Movible } from "./Movible";

export interface Reserva extends Movible, LaravelObject {
    nombre: string;
    fecha: string;
}

export interface ReservaForm extends Movible {
    [key: string]: any;
    nombre: string;
    fecha: string;
}

export function defaultReservaForm(): ReservaForm {
    return {
        nombre: "",
        fecha: ""
    };
}