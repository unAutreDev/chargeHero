import { Station } from "../../../types/station";
import ChargingStation from "./ChargingStation";

type CellProps = {
    x: string,
    y: string,
    station?: Station,
    handleCellClick: (x: string, y: string) => void
};

export default function Cell({ x, y, station, handleCellClick }: CellProps) {
    return (
        <div
            className={`grid-cell ${station ? 'has-station' : ''}`}
            onClick={() => handleCellClick(x, y)}
            title={station ? `${station.name} (${station.status})` : `Empty Plot (${x},${y})`}
        >
            {station ?
                <ChargingStation station={station} /> : (
                    <div className="cell-coords"></div>
                )}
        </div>
    );
}