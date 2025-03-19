import { LaravelObject } from "./LaravelObject";
import { Movible, MovibleForm } from "./Movible";
import { defaultMovimientoForm, MovimientoForm } from "./Movimiento";

export interface Salida extends Movible, LaravelObject {
    descripcion?: Text;
}

export interface SalidaForm extends MovibleForm {
    [key: string]: any;
    descripcion?: string;
}

export function defaultSalidaForm(): SalidaForm{
    return {
        movible_type: "Salida",
        descripcion: "",
    };
}