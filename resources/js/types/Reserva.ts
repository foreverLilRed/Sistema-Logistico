import { LaravelObject } from "./LaravelObject";
import { Movible } from "./Movible";

export interface Reserva extends Movible, LaravelObject {
    nombre: string;
    fecha: string;
}