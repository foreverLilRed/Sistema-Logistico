import { LaravelObject } from "./LaravelObject";
import { Movible, MovibleForm } from "./Movible";

export interface Venta extends Movible, LaravelObject {
    responsable?: Text;
}

export interface VentaForm extends MovibleForm {
    [key: string]: any;
    responsable?: string;
}

export function defaultVentaForm(): VentaForm{
    return {
        movible_type: "Venta",
        responsable: "",
    };
}