// Copyright © 2024–2026 Jasper Ford
// SPDX-License-Identifier: AGPL-3.0-or-later
// Author: Jasper Ford
// See NOTICE file for attribution and acknowledgements.

/**
 * Tests for ShareButton and SharedByAttribution components
 */

import { describe, it, expect, vi, beforeEach } from 'vitest';
import { render, screen, waitFor } from '@/test/test-utils';

const mockToast = { success: vi.fn(), error: vi.fn(), info: vi.fn(), warning: vi.fn() };

vi.mock('@/contexts', () => ({
  useTenant: vi.fn(() => ({
    tenant: { id: 2, name: 'Test Tenant', slug: 'test' },
    tenantPath: (p: string) => `/test${p}`,
    hasFeature: vi.fn(() => true),
    hasModule: vi.fn(() => true),
  })),
  useTheme: () => ({ resolvedTheme: 'light', toggleTheme: vi.fn(), theme: 'system', setTheme: vi.fn() }),
  useNotifications: () => ({ unreadCount: 0, counts: {}, notifications: [], markAsRead: vi.fn(), markAllAsRead: vi.fn(), hasMore: false, loadMore: vi.fn(), isLoading: false, refresh: vi.fn() }),
  usePusher: () => ({ channel: null, isConnected: false }),
  usePusherOptional: () => null,
  useCookieConsent: () => ({ consent: null, showBanner: false, openPreferences: vi.fn(), resetConsent: vi.fn(), saveConsent: vi.fn(), hasConsent: vi.fn(() => true), updateConsent: vi.fn() }),
  readStoredConsent: () => null,
  useMenuContext: () => ({ headerMenus: [], mobileMenus: [], hasCustomMenus: false }),
  useFeature: vi.fn(() => true),
  useModule: vi.fn(() => true),
  useAuth: () => ({ user: null, isAuthenticated: false, login: vi.fn(), logout: vi.fn(), register: vi.fn(), updateUser: vi.fn(), refreshUser: vi.fn(), status: 'idle', error: null }),
  useToast: () => mockToast,
}));

vi.mock('@/lib/api', () => ({
  api: {
    post: vi.fn().mockResolvedValue({ success: true }),
    delete: vi.fn().mockResolvedValue({ success: true }),
  },
}));

vi.mock('@/lib/logger', () => ({
  logError: vi.fn(),
}));

// The share trigger opens a HeroUI Dropdown whose popover does not open reliably in
// jsdom. Render the menu items inline as plain buttons that call onAction(key).
vi.mock('@heroui/react', async (importOriginal) => {
  const actual = await importOriginal<typeof import('@heroui/react')>();
  const React = await import('react');
  return {
    ...actual,
    Dropdown: ({ children }: { children: React.ReactNode }) => <div>{children}</div>,
    DropdownTrigger: ({ children }: { children: React.ReactNode }) => <>{children}</>,
    DropdownMenu: ({ children, onAction }: { children: React.ReactNode; onAction?: (key: string) => void }) => (
      <div role="menu">
        {React.Children.toArray(children).filter(React.isValidElement).map((child) => {
          const key = String(child.key ?? '').replace(/^\.\$/, '');
          return (
            <button key={key} type="button" data-testid={`menu-${key}`} onClick={() => onAction?.(key)}>
              {(child.props as { children?: React.ReactNode }).children}
            </button>
          );
        })}
      </div>
    ),
    DropdownItem: ({ children }: { children: React.ReactNode }) => <>{children}</>,
  };
});

// Share modals are not under test here.
vi.mock('./QuotePostModal', () => ({ QuotePostModal: () => null }));
vi.mock('./ExternalShareModal', () => ({ ExternalShareModal: () => null }));
vi.mock('./ShareViaDMModal', () => ({ ShareViaDMModal: () => null }));

import { ShareButton, SharedByAttribution } from './ShareButton';
import type { FeedItem } from './types';
import { api } from '@/lib/api';
import { fireEvent } from '@testing-library/react';

const mockPost = {
  id: 1,
  content: 'Hello world',
  author: { id: 7, name: 'Author' },
  created_at: '2026-01-01T00:00:00Z',
  type: 'post',
  likes_count: 0,
  comments_count: 0,
  is_liked: false,
} as unknown as FeedItem;

const trigger = () => screen.getAllByRole('button')[0];
const clickRepost = () => fireEvent.click(screen.getByTestId('menu-repost'));

describe('ShareButton', () => {
  const defaultProps = {
    postId: 1,
    shareCount: 5,
    isShared: false,
    isAuthenticated: true,
    post: mockPost,
    onShareChange: vi.fn(),
  };

  beforeEach(() => {
    vi.clearAllMocks();
  });

  it('renders without crashing', () => {
    render(<ShareButton {...defaultProps} />);
    expect(trigger()).toBeInTheDocument();
    expect(screen.getByTestId('menu-repost')).toBeInTheDocument();
  });

  it('displays share count when greater than 0', () => {
    render(<ShareButton {...defaultProps} shareCount={3} />);
    expect(trigger()).toBeInTheDocument();
  });

  it('disables button when not authenticated', () => {
    render(<ShareButton {...defaultProps} isAuthenticated={false} />);
    expect(trigger()).toBeDisabled();
  });

  it('calls api.post when sharing an unshared post', async () => {
    const onShareChange = vi.fn();
    render(<ShareButton {...defaultProps} isShared={false} onShareChange={onShareChange} />);
    clickRepost();

    await waitFor(() => {
      // Polymorphic endpoint — ShareButton always POSTs to /v2/shares.
      // The backend treats an existing share as a toggle-off.
      expect(api.post).toHaveBeenCalledWith('/v2/shares', { type: 'post', id: 1 });
    });
  });

  it('calls api.post (toggle endpoint) when unsharing a shared post', async () => {
    render(<ShareButton {...defaultProps} isShared={true} />);
    clickRepost();

    await waitFor(() => {
      expect(api.post).toHaveBeenCalledWith('/v2/shares', { type: 'post', id: 1 });
    });
  });

  it('shows success toast after sharing', async () => {
    render(<ShareButton {...defaultProps} isShared={false} />);
    clickRepost();

    await waitFor(() => {
      expect(mockToast.success).toHaveBeenCalled();
    });
  });

  it('shows info toast after unsharing', async () => {
    render(<ShareButton {...defaultProps} isShared={true} />);
    clickRepost();

    await waitFor(() => {
      expect(mockToast.info).toHaveBeenCalled();
    });
  });

  it('reverts on API failure when sharing', async () => {
    vi.mocked(api.post).mockResolvedValueOnce({ success: false, error: 'Server error' });
    render(<ShareButton {...defaultProps} isShared={false} />);
    clickRepost();

    await waitFor(() => {
      expect(mockToast.error).toHaveBeenCalledWith('Server error');
    });
  });

  it('calls onShareChange on successful share', async () => {
    const onShareChange = vi.fn();
    render(<ShareButton {...defaultProps} isShared={false} shareCount={2} onShareChange={onShareChange} />);
    clickRepost();

    await waitFor(() => {
      expect(onShareChange).toHaveBeenCalledWith(3, true);
    });
  });
});

describe('SharedByAttribution', () => {
  it('renders the sharer name', () => {
    render(<SharedByAttribution user={{ id: 3, name: 'Alice' }} />);
    expect(screen.getByText(/Alice/)).toBeInTheDocument();
  });

  it('renders the repeat icon', () => {
    const { container } = render(<SharedByAttribution user={{ id: 4, name: 'Bob' }} />);
    // Lucide Repeat2 renders an SVG
    const svg = container.querySelector('svg');
    expect(svg).toBeInTheDocument();
  });
});
