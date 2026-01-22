import Cell from "./Cell";
import useGridState from "../../../hooks/useGridState";
import StationOptionsModal from "./StationOptionsModal";

export default function Grid({ gridSize = 10 }) {
    const {
        stations,
        selectedStation,
        handleCellClick,
        closeModal,
        deleteStation,
        repairStation
    } = useGridState();

    const cells = [];
    for (let x = 0; x < gridSize; x++) {
        for (let y = 0; y < gridSize; y++) {
            const key = `${x}-${y}`;
            cells.push(
                <Cell
                    key={key}
                    x={`${x}`}
                    y={`${y}`}
                    station={stations[key]}
                    handleCellClick={handleCellClick}
                />
            );
        }
    }

    return (
        <>
            <div className={'grid-container'} style={{
                display: 'grid',
                gridTemplateColumns: `repeat(${gridSize}, 1fr)`,
                gridTemplateRows: `repeat(${gridSize}, 1fr)`
            }}>
                {cells}
            </div>

            {selectedStation && (
                <StationOptionsModal
                    station={selectedStation}
                    onClose={closeModal}
                    onDelete={() => deleteStation(selectedStation.id)}
                    onRepair={() => repairStation(selectedStation.id)}
                />
            )}
        </>
    );
};