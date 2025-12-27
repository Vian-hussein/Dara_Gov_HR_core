import React from 'react';
import { useLanguage } from '../../context/LanguageContext';

const DataTable = ({ columns, data, onRowClick, actions }) => {
    const { t } = useLanguage();

    if (!data || data.length === 0) {
        return (
            <div className="table-container">
                <div className="p-4 text-center text-secondary">
                    {t('noData')}
                </div>
            </div>
        );
    }

    return (
        <div className="table-container">
            <table>
                <thead>
                    <tr>
                        {columns.map((column, index) => (
                            <th key={index}>
                                {column.label}
                            </th>
                        ))}
                        {actions && <th>{t('actions')}</th>}
                    </tr>
                </thead>
                <tbody>
                    {data.map((row, rowIndex) => (
                        <tr 
                            key={rowIndex}
                            onClick={() => onRowClick && onRowClick(row)}
                            style={{ cursor: onRowClick ? 'pointer' : 'default' }}
                        >
                            {columns.map((column, colIndex) => (
                                <td key={colIndex}>
                                    {column.render 
                                        ? column.render(row[column.field], row)
                                        : row[column.field]
                                    }
                                </td>
                            ))}
                            {actions && (
                                <td>
                                    <div className="flex gap-1">
                                        {actions(row)}
                                    </div>
                                </td>
                            )}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    );
};

export default DataTable;


