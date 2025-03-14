import { LaravelObject } from "./LaravelObject";
import { Movible } from "./Movible";

export interface Salida extends Movible, LaravelObject {
    descripcion?: Text;
}

export interface SalidaForm extends Movible {
    [key: string]: any;
    descripcion?: string;
}

export function defaultSalidaForm(): SalidaForm {
    return {
        descripcion: undefined
    };
}