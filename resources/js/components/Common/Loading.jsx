import React from 'react';
import { useLanguage } from '../../context/LanguageContext';

const Loading = ({ message }) => {
    const { t } = useLanguage();
    
    return (
        <div className="loading-container">
            <div className="flex flex-col items-center gap-2">
                <div className="spinner"></div>
                <p className="text-secondary">{message || t('loading')}</p>
            </div>
        </div>
    );
};

export default Loading;


