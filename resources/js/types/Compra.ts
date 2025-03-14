import { Movible } from "./Movible";
import { LaravelObject } from "./LaravelObject";
import { MovimientoForm, defaultMovimientoForm  } from "./Movimiento";

export interface Compra extends Movible, LaravelObject {
    tipo_documento: string;
    numero_documento: string;
    fecha: string;
    monto: number;
}

export interface CompraForm extends Movible {
    tipo_documento: "",
    numero_documento: "",
    fecha: "",
    monto: number,
    [key: string]: any;
}

export function defaultCompraForm(): CompraForm {
    return {
        tipo_documento: "",
        numero_documento: "",
        fecha: "",
        monto: 0
    };
}
