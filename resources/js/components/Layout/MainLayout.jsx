import React, { useState } from 'react';
import { Outlet, useLocation } from 'react-router-dom';
import Sidebar from './Sidebar';
import Topbar from './Topbar';

const MainLayout = () => {
    const location = useLocation();
    console.log('🏗️ MAIN LAYOUT RENDERING - Current route:', location.pathname);
    const [sidebarOpen, setSidebarOpen] = useState(false);

    const handleMenuToggle = () => {
        setSidebarOpen(!sidebarOpen);
    };

    const handleSidebarClose = () => {
        setSidebarOpen(false);
    };

    return (
        <div className="app-container">
            <Sidebar isOpen={sidebarOpen} onClose={handleSidebarClose} />
            
            <div className="main-content">
                <Topbar onMenuToggle={handleMenuToggle} />
                
                <div className="content">
                    <Outlet />
                </div>
            </div>
        </div>
    );
};

export default MainLayout;


