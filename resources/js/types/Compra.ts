import { Movible, MovibleForm } from "./Movible";
import { LaravelObject } from "./LaravelObject";
import { MovimientoForm, defaultMovimientoForm } from "./Movimiento";

export interface Compra extends Movible, LaravelObject {
    tipo_documento: string;
    numero_documento: string;
    fecha: string;
    monto: number;
}

export interface CompraForm extends MovibleForm {
    tipo_documento: string;
    numero_documento: string;
    fecha: string;
    monto: number;
}

export function defaultCompraForm(): CompraForm{
    return {
        movible_type: "Compra",
        tipo_documento: "",
        numero_documento: "",
        fecha: "",
        monto: 0,
    };
}
