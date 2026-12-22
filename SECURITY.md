# Security Policy for Cap-Imp

## 🔒 Supported Versions

We provide security updates for the **latest stable release** of Cap-Imp. Older versions may receive security updates at the maintainers' discretion, but we strongly recommend using the latest version to ensure you have all security fixes.

| Version | Supported |
|---------|-----------|
| Latest (v0.x.y) | ✅ Yes |
| Previous versions | ⚠️ Limited |
| Unreleased | ❌ No |

## 📧 Reporting a Vulnerability

**Do not report security vulnerabilities through public GitHub issues, discussions, or pull requests.**

To report a security vulnerability in Cap-Imp, please send an email to **cap-imp@archi-volt.eu** with the following information:

1. **Subject**: `[SECURITY] Cap-Imp Vulnerability Report`
2. **Description**: Detailed description of the vulnerability
3. **Steps to reproduce**: Clear steps to reproduce the issue
4. **Impact**: Potential impact of the vulnerability
5. **Proof of concept**: If available, a minimal proof of concept (do not include actual exploit code)
6. **Your contact information**: For follow-up questions

### What to Expect

- We will acknowledge receipt of your report **within 48 hours**
- We will investigate the issue and provide a timeline for resolution **within 1 week**
- We will work with you to understand and verify the vulnerability
- We will notify you when the fix is ready for release
- We will credit you in the release notes (unless you prefer to remain anonymous)

## ⚡ Security Update Process

1. **Private disclosure**: Security vulnerabilities are discussed privately with the reporter
2. **Fix development**: A fix is developed and tested internally
3. **Release preparation**: The fix is included in the next release or a hotfix
4. **Public disclosure**: The vulnerability is publicly disclosed with the release
5. **Notification**: Users are notified through:
   - GitHub Release notes
   - GitHub Security Advisories (if applicable)
   - Email to project subscribers (if applicable)

## 🛡️ Security Best Practices

### For Users

- Always use the **latest stable version** of Cap-Imp
- Keep your dependencies (PHP, Composer packages, database) up to date
- Use strong, unique passwords for all accounts
- Enable HTTPS for all production deployments
- Regularly back up your database
- Review the [Symfony Security Advisories](https://symfony.com/security) for your Symfony version

### For Developers

- Never commit sensitive information (API keys, passwords, tokens) to the repository
- Use environment variables for configuration
- Sanitize all user input
- Use prepared statements for database queries (Doctrine ORM helps with this)
- Follow the principle of least privilege
- Review code for security vulnerabilities before merging

### For Contributors

- Report security vulnerabilities **privately** (do not open public issues)
- Do not disclose vulnerabilities until they are fixed and published
- Follow the [OWASP Top Ten](https://owasp.org/www-project-top-ten/) guidelines
- Use secure coding practices

## 📜 Scope

This security policy applies to:
- The Cap-Imp source code
- All official Cap-Imp repositories
- The Cap-Imp website and documentation
- All official Cap-Imp services and infrastructure

## 📝 Attribution

This security policy is inspired by and based on best practices from:
- [GitHub Security Policy Template](https://docs.github.com/en/code-security/security-advisories/repository-security-advisories/about-repository-security-advisories)
- [OWASP Security Guidelines](https://owasp.org/www-project-cheat-sheets/)
- [Symfony Security Best Practices](https://symfony.com/doc/current/best_practices/security.html)

---

## 🙏 Thank You

We appreciate your efforts in helping keep Cap-Imp secure for everyone. Your responsible disclosure allows us to fix vulnerabilities before they can be exploited.

**For security-related questions, please contact: cap-imp@archi-volt.eu**
