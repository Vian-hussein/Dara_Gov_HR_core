import React from 'react';
import { useLanguage } from '../../context/LanguageContext';

const Topbar = ({ onMenuToggle }) => {
    const { language, toggleLanguage } = useLanguage();

    return (
        <div className="topbar">
            <div className="topbar-left">
                <button className="menu-toggle" onClick={onMenuToggle}>
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <div className="breadcrumb">
                    <span className="breadcrumb-item">
                        نظام الموارد البشرية
                    </span>
                </div>
            </div>

            <div className="topbar-right">
                <div className="language-switcher">
                    <button
                        className={`lang-btn ${language === 'ar' ? 'active' : ''}`}
                        onClick={toggleLanguage}
                    >
                        ع
                    </button>
                    <button
                        className={`lang-btn ${language === 'en' ? 'active' : ''}`}
                        onClick={toggleLanguage}
                    >
                        EN
                    </button>
                </div>

                <div className="user-menu">
                    <div className="user-avatar">
                        A
                    </div>
                    <div className="user-info">
                        <div className="user-name">Admin User</div>
                        <div className="user-role">مدير النظام</div>
                    </div>
                </div>
            </div>
        </div>
    );
};

export default Topbar;


