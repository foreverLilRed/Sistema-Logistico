import { LaravelObject } from "./LaravelObject";

export interface Clasificacion extends LaravelObject {
    nombre: string;
}

export interface ClasificacionForm {
    nombre: string;
    [key: string]: any; 
}

export function defaultClasificacionForm(): ClasificacionForm {
    return {
        nombre: "",
    };
}
