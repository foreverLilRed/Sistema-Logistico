import { Movible } from "./Movible";
import { LaravelObject } from "./LaravelObject";
import { MovimientoForm, defaultMovimientoForm  } from "./Movimiento";

export interface Compra extends Movible, LaravelObject {
    tipo_documento: string;
    numero_documento: string;
    fecha: string;
    monto: number;
}

export interface CompraForm<T extends MovimientoForm> {
    movimiento: T;
    tipo_documento: "",
    numero_documento: "",
    fecha: "",
    monto: 0,
    [key: string]: any;
}

export function defaultCompraForm(): CompraForm<MovimientoForm> {
    return {
        movimiento: defaultMovimientoForm(),
        tipo_documento: "",
        numero_documento: "",
        fecha: "",
        monto: 0
    };
}
