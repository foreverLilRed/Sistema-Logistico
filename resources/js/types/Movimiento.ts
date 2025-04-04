import { LaravelObject } from "./LaravelObject";
import { defaultMovibleForm, Movible, MovibleForm } from "./Movible";
import { Solicitante } from "./Solicitante";
import { PartialStock } from "./Stock";

export interface Movimiento<T extends Movible> extends LaravelObject {
    stock: PartialStock;
    movible: T;
    solicitante: Solicitante;
    monto: number;
    fecha: string;
    observaciones?: string;
}

export interface MovimientoForm {
    [key: string]: any;
    stock_id: number | null;
    solicitante_id: number | null;
    monto: number;
    fecha: string;
    observaciones?: string;
    movible: MovibleForm;  
    errors?: Object
}

export function defaultMovimientoForm(movible: MovibleForm = defaultMovibleForm()): MovimientoForm {
    return {
        stock_id: null,
        solicitante_id: null,
        monto: 0,
        fecha: "",
        observaciones: "",
        movible, 
    };
}

