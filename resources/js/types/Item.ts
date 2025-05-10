import { Categoria } from "./Categoria";
import { Clasificacion } from "./Clasificacion";
import { LaravelObject } from "./LaravelObject";

export interface Item extends LaravelObject {
    nombre: string;
    descripcion?: string;
    categoria: Categoria;
    clasificacion?: Clasificacion;
}

export type ItemParcial = Partial<Item>;

export interface ItemForm {
    nombre: string;
    descripcion?: string;
    categoria_id: number | null;
    clasificacion_id: number | null;
    [key: string]: any; 
}

export function defaultItemForm(): ItemForm {
    return {
        nombre: "",
        descripcion: "",
        categoria_id: null,
        clasificacion_id: null,
    };
}
