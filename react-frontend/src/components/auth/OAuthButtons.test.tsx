// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

import { describe, it, expect, vi } from 'vitest';
import { render, screen } from '@testing-library/react';
import { MemoryRouter } from 'react-router-dom';

vi.mock('@/contexts', () => ({
  useTenant: () => ({ tenantPath: (p: string) => `/test${p}` }),
}));

vi.mock('react-i18next', () => ({
  useTranslation: () => ({ t: (key: string) => key }),
  Trans: ({ i18nKey }: { i18nKey: string }) => <span>{i18nKey}</span>,
}));

import { OAuthButtons } from './OAuthButtons';

const show = (intent: 'login' | 'register') =>
  render(
    <MemoryRouter>
      <OAuthButtons intent={intent} enabledProviders={['google']} />
    </MemoryRouter>
  );

describe('OAuthButtons', () => {
  it('states the terms and minimum age when signing up', () => {
    show('register');
    expect(screen.getByText('register.oauth_terms')).toBeInTheDocument();
  });

  it('leaves them out when signing in', () => {
    show('login');
    expect(screen.getByText('oauth.continue_with_google')).toBeInTheDocument();
    expect(screen.queryByText('register.oauth_terms')).not.toBeInTheDocument();
  });
});
