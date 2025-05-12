import { Almacen } from "./Almacen";
import { ItemParcial } from "./Item";
import { LaravelObject } from "./LaravelObject";
import { Solicitante } from "./Solicitante";
import { Unidad } from "./Unidad";

export interface Stock extends LaravelObject {
    item: ItemParcial
    almacen: Almacen
    unidad: Unidad
    stock_total: number
    stock_disponible: number
    stock_minimo: number
    costo_total: number
    costo_unitario: number
    mayor_demandante?: Solicitante
}

export type PartialStock = Partial<Stock>

export interface StockForm {
    [key: string]: any;
    item_id: number;
    almacen_id: number;
    unidad_id: number;
    stock_minimo: number;
}

export type StockFormPartial = Partial<StockForm>;

export function defaultStockForm(): StockForm {
    return {
        item_id: 0,
        almacen_id: 0,
        unidad_id: 0,
        stock_minimo: 0
    };
}