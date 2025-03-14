import { LaravelObject } from "./LaravelObject";

export interface Almacen extends LaravelObject {
    nombre: string;
    direccion?: string;
}

export interface AlmacenForm {
    [key: string]: any;
    nombre: string;
    direccion?: string;
}

export function defaultAlmacenForm(): AlmacenForm {
    return {
        nombre: "",
        direccion: ""
    };
}