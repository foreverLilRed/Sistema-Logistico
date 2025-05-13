import { Movible, MovibleForm } from "./Movible";
import { LaravelObject } from "./LaravelObject";

export interface Ingreso extends Movible, LaravelObject {
    observacion?: string;
}

export interface IngresoForm extends MovibleForm {
    observacion?: string;
}

export function defaultIngresoForm(): IngresoForm {
    return {
        movible_type: "Ingreso",
        observacion: "",
    };
}