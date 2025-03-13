import { LaravelObject } from "./LaravelObject";
import { Movible } from "./Movible";

export interface Salida extends Movible, LaravelObject {
    descripcion?: Text;
}