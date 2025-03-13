import { LaravelObject } from "./LaravelObject";
import { Movible } from "./Movible";
import { Reserva } from "./Reserva";

export interface Devolucion extends Movible, LaravelObject {
    motivo: Text;
    reserva: Reserva;
    observaciones?: Text;
    fecha_devolucion: string;
}