
import React, { useState, useCallback, useEffect, useRef } from 'react';
import LoginPage from './components/auth/LoginPage';
import DashboardPage from './components/dashboard/DashboardPage';
import { isAuthenticated as checkAuth, logout as authLogout } from './utils/auth';

const App: React.FC = () => {
  const [isAuthenticated, setIsAuthenticated] = useState<boolean>(false);
  const [isLoading, setIsLoading] = useState<boolean>(true);
  const sessionExpiredHandledRef = useRef(false);

  // Verificar autenticação ao carregar a página
  useEffect(() => {
    const checkAuthentication = () => {
      const authenticated = checkAuth();
      setIsAuthenticated(authenticated);
      setIsLoading(false);
    };

    checkAuthentication();
  }, []);

  useEffect(() => {
    const originalFetch = window.fetch.bind(window);

    const isAuthEndpoint = (url: string) => {
      return (
        url.includes('/auth/login') ||
        url.includes('/auth/register') ||
        url.includes('/auth/verify') ||
        url.includes('/auth/validate-password')
      );
    };

    const getRequestUrl = (input: RequestInfo | URL) => {
      if (typeof input === 'string') return input;
      if (input instanceof URL) return input.toString();
      if (input instanceof Request) return input.url;
      return '';
    };

    window.fetch = async (input: RequestInfo | URL, init?: RequestInit) => {
      const response = await originalFetch(input, init);

      try {
        if (sessionExpiredHandledRef.current) return response;

        const token = localStorage.getItem('token');
        if (!token) return response;

        const url = getRequestUrl(input);
        if (isAuthEndpoint(url)) return response;

        const shouldInspectBody = response.status === 401 || response.status === 403 || response.status === 500;
        const responseText = shouldInspectBody ? await response.clone().text() : '';

        const tokenError =
          response.status === 401 ||
          /token expirado|token inválido|assinatura inválida/i.test(responseText);

        if (tokenError) {
          sessionExpiredHandledRef.current = true;
          authLogout();
          setIsAuthenticated(false);
          alert('Sua sessão expirou. Faça login novamente.');
        }
      } catch {
        // Ignorar erros de inspeção de resposta
      }

      return response;
    };

    return () => {
      window.fetch = originalFetch;
    };
  }, []);

  const handleLoginSuccess = useCallback(() => {
    sessionExpiredHandledRef.current = false;
    setIsAuthenticated(true);
  }, []);

  const handleLogout = useCallback(() => {
    authLogout(); // Remove token e dados do localStorage
    sessionExpiredHandledRef.current = false;
    setIsAuthenticated(false);
  }, []);

  // Mostrar loading enquanto verifica autenticação
  if (isLoading) {
    return (
      <div className="min-h-screen flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
          <p className="mt-4 text-gray-600">Carregando...</p>
        </div>
      </div>
    );
  }

  return (
    <div className="min-h-screen antialiased">
      {isAuthenticated ? (
        <DashboardPage onLogout={handleLogout} />
      ) : (
        <LoginPage onLoginSuccess={handleLoginSuccess} />
      )}
    </div>
  );
};

export default App;
