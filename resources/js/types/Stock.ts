import { Almacen } from "./Almacen";
import { ItemParcial } from "./Item";
import { Unidad } from "./Unidad";

export interface Stock {
    id: number;
    item: ItemParcial;
    almacen: Almacen;
    unidad: Unidad;
    creacion: string;
    actualizacion: string;
}

export type PartialStock = Partial<Stock>