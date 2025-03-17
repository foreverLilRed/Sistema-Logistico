import { Categoria } from "./Categoria";
import { LaravelObject } from "./LaravelObject";

export interface Item extends LaravelObject {
    nombre: string;
    descripcion?: string;
}

export interface ItemConCategoria extends Item {
    categoria: Categoria;
}

export type ItemParcial = Partial<Item>;

export interface ItemForm {
    nombre: string;
    descripcion?: string;
    categoria_id: number | null;
    [key: string]: any; 
}

export function defaultItemForm(): ItemForm {
    return {
        nombre: "",
        descripcion: "",
        categoria_id: null
    };
}
