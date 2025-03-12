import { Categoria } from "./Categoria";

export interface Item {
    id: number;
    nombre: string;
    descripcion?: string;
    creacion: string;
    actualizacion: string;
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
