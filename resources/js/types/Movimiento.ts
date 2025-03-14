import { LaravelObject } from "./LaravelObject";
import { Movible } from "./Movible";
import { PartialStock, Stock } from "./Stock";

export interface Movimiento<T extends Movible> extends LaravelObject {
    stock: PartialStock;
    movible: T;
    descripcion?: Text;
    monto: number,
    fecha: string,
    observaciones?: Text
}

export interface MovimientoForm<T> {
    stock_id: number;
    descripcion?: string;
    monto: number;
    fecha: Date;
    observaciones?: string;
    movible: T;
}

export function defaultMovimientoForm<T>(
    defaultMovibleForm: () => T
): MovimientoForm<T> {
    return {
        stock_id: 0,
        descripcion: undefined,
        monto: 0,
        fecha: new Date(),
        observaciones: undefined,
        movible: defaultMovibleForm()
    };
}

