import javax.swing.*;
import javax.swing.table.DefaultTableModel;
import java.awt.*;
import java.sql.*;

public class TutorLinkAdminApp extends JFrame {
    private static final String DB_URL = "jdbc:mysql://localhost:3306/tutorlink_db";
    private static final String DB_USER = "admin";
    private static final String DB_PASS = "password123";

    private CardLayout cardLayout = new CardLayout();
    private JPanel mainPanel = new JPanel(cardLayout);

    // Login Components
    private JTextField txtLoginEmail = new JTextField(20);
    private JPasswordField txtLoginPass = new JPasswordField(20);

    // Tables & Models
    private DefaultTableModel userModel = new DefaultTableModel(new String[]{"ID", "Full Name", "Email", "Role", "Points", "Badge"}, 0);
    private JTable tblUsers = new JTable(userModel);
    private JTextField txtSearchUser = new JTextField(15);

    private DefaultTableModel postModel = new DefaultTableModel(new String[]{"ID", "Tutor ID", "Headline", "Subject", "Level", "Rate/Hr", "Mode", "Location"}, 0);
    private JTable tblPosts = new JTable(postModel);
    private JTextField txtSearchPost = new JTextField(15);

    private DefaultTableModel reportModel = new DefaultTableModel(new String[]{"ID", "Reported ID", "Reporter ID", "Reason", "Details", "Status"}, 0);
    private JTable tblReports = new JTable(reportModel);

    public TutorLinkAdminApp() {
        setTitle("TutorLink PH - Admin Management System (GUI)");
        setSize(950, 600);
        setDefaultCloseOperation(EXIT_ON_CLOSE);
        setLocationRelativeTo(null);

        mainPanel.add(createLoginPanel(), "LOGIN");
        mainPanel.add(createDashboardPanel(), "DASHBOARD");

        add(mainPanel);
        cardLayout.show(mainPanel, "LOGIN");
    }

    private Connection getConnection() throws SQLException {
        return DriverManager.getConnection(DB_URL, DB_USER, DB_PASS);
    }

    // 1. LOGIN SCREEN
    private JPanel createLoginPanel() {
        JPanel panel = new JPanel(new GridBagLayout());
        panel.setBackground(new Color(240, 244, 248));
        GridBagConstraints gbc = new GridBagConstraints();
        gbc.insets = new Insets(8, 8, 8, 8);

        JLabel lblTitle = new JLabel("TutorLink PH — Admin Login");
        lblTitle.setFont(new Font("SansSerif", Font.BOLD, 22));
        gbc.gridx = 0; gbc.gridy = 0; gbc.gridwidth = 2;
        panel.add(lblTitle, gbc);

        gbc.gridwidth = 1; gbc.gridy = 1;
        panel.add(new JLabel("Admin Email:"), gbc);
        gbc.gridx = 1;
        txtLoginEmail.setText("admin@tutorlink.ph");
        panel.add(txtLoginEmail, gbc);

        gbc.gridx = 0; gbc.gridy = 2;
        panel.add(new JLabel("Password:"), gbc);
        gbc.gridx = 1;
        txtLoginPass.setText("admin123");
        panel.add(txtLoginPass, gbc);

        JButton btnLogin = new JButton("Sign In");
        btnLogin.setBackground(new Color(59, 89, 152));
        btnLogin.setForeground(Color.WHITE);
        gbc.gridx = 0; gbc.gridy = 3; gbc.gridwidth = 2;
        panel.add(btnLogin, gbc);

        btnLogin.addActionListener(e -> authenticateAdmin());
        return panel;
    }

    private void authenticateAdmin() {
        String email = txtLoginEmail.getText().trim();
        String pass = new String(txtLoginPass.getPassword()).trim();

        if (email.isEmpty() || pass.isEmpty()) {
            JOptionPane.showMessageDialog(this, "Please enter both email and password.", "Validation Error", JOptionPane.WARNING_MESSAGE);
            return;
        }

        String sql = "SELECT * FROM users WHERE email = ? AND password = ? AND role = 'admin'";
        try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement(sql)) {
            ps.setString(1, email);
            ps.setString(2, pass);
            ResultSet rs = ps.executeQuery();
            if (rs.next()) {
                JOptionPane.showMessageDialog(this, "Welcome, " + rs.getString("full_name") + "!");
                refreshAllTables();
                cardLayout.show(mainPanel, "DASHBOARD");
            } else {
                JOptionPane.showMessageDialog(this, "Invalid Admin credentials.", "Access Denied", JOptionPane.ERROR_MESSAGE);
            }
        } catch (SQLException ex) {
            JOptionPane.showMessageDialog(this, "Database Error: " + ex.getMessage(), "Error", JOptionPane.ERROR_MESSAGE);
        }
    }

    // 2. MAIN DASHBOARD
    private JPanel createDashboardPanel() {
        JPanel dashboard = new JPanel(new BorderLayout());

        JPanel topBar = new JPanel(new BorderLayout());
        topBar.setBackground(new Color(44, 62, 80));
        topBar.setBorder(BorderFactory.createEmptyBorder(10, 15, 10, 15));
        JLabel lblHeader = new JLabel("TutorLink PH — Desktop Administration Console");
        lblHeader.setForeground(Color.WHITE);
        lblHeader.setFont(new Font("SansSerif", Font.BOLD, 16));

        JButton btnLogout = new JButton("Logout");
        btnLogout.addActionListener(e -> cardLayout.show(mainPanel, "LOGIN"));

        topBar.add(lblHeader, BorderLayout.WEST);
        topBar.add(btnLogout, BorderLayout.EAST);
        dashboard.add(topBar, BorderLayout.NORTH);

        JTabbedPane tabs = new JTabbedPane();
        tabs.addTab("Users & Tutors (CRUD)", createUsersTab());
        tabs.addTab("Tutoring Posts (CRUD)", createPostsTab());
        tabs.addTab("User Reports", createReportsTab());

        dashboard.add(tabs, BorderLayout.CENTER);
        return dashboard;
    }

    // TAB 1: USERS CRUD
    private JPanel createUsersTab() {
        JPanel panel = new JPanel(new BorderLayout(10, 10));
        panel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        JPanel top = new JPanel(new FlowLayout(FlowLayout.LEFT));
        top.add(new JLabel("Search Name/Email:"));
        top.add(txtSearchUser);
        JButton btnSearch = new JButton("Search");
        JButton btnRefresh = new JButton("Refresh");
        top.add(btnSearch);
        top.add(btnRefresh);

        JPanel bottom = new JPanel(new FlowLayout(FlowLayout.RIGHT));
        JButton btnAdd = new JButton("Add User");
        JButton btnVerify = new JButton("Verify Tutor Badge");
        JButton btnDelete = new JButton("Delete User");
        JButton btnPrint = new JButton("Print Users Report");
        bottom.add(btnAdd);
        bottom.add(btnVerify);
        bottom.add(btnDelete);
        bottom.add(btnPrint);

        btnSearch.addActionListener(e -> loadUsers(txtSearchUser.getText().trim()));
        btnRefresh.addActionListener(e -> { txtSearchUser.setText(""); loadUsers(""); });
        btnAdd.addActionListener(e -> addUserDialog());
        btnVerify.addActionListener(e -> verifySelectedTutor());
        btnDelete.addActionListener(e -> deleteSelectedRow(tblUsers, "users", () -> loadUsers("")));
        btnPrint.addActionListener(e -> printTable(tblUsers, "TutorLink PH - Users Report"));

        panel.add(top, BorderLayout.NORTH);
        panel.add(new JScrollPane(tblUsers), BorderLayout.CENTER);
        panel.add(bottom, BorderLayout.SOUTH);
        return panel;
    }

    // TAB 2: POSTS CRUD
    private JPanel createPostsTab() {
        JPanel panel = new JPanel(new BorderLayout(10, 10));
        panel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        JPanel top = new JPanel(new FlowLayout(FlowLayout.LEFT));
        top.add(new JLabel("Search Subject/Location:"));
        top.add(txtSearchPost);
        JButton btnSearch = new JButton("Search");
        JButton btnRefresh = new JButton("Refresh");
        top.add(btnSearch);
        top.add(btnRefresh);

        JPanel bottom = new JPanel(new FlowLayout(FlowLayout.RIGHT));
        JButton btnEditRate = new JButton("Update Rate/Hr");
        JButton btnDelete = new JButton("Delete Post");
        JButton btnPrint = new JButton("Print Posts Report");
        bottom.add(btnEditRate);
        bottom.add(btnDelete);
        bottom.add(btnPrint);

        btnSearch.addActionListener(e -> loadPosts(txtSearchPost.getText().trim()));
        btnRefresh.addActionListener(e -> { txtSearchPost.setText(""); loadPosts(""); });
        btnEditRate.addActionListener(e -> updatePostRate());
        btnDelete.addActionListener(e -> deleteSelectedRow(tblPosts, "tutoring_posts", () -> loadPosts("")));
        btnPrint.addActionListener(e -> printTable(tblPosts, "TutorLink PH - Tutoring Posts Report"));

        panel.add(top, BorderLayout.NORTH);
        panel.add(new JScrollPane(tblPosts), BorderLayout.CENTER);
        panel.add(bottom, BorderLayout.SOUTH);
        return panel;
    }

    // TAB 3: REPORTS
    private JPanel createReportsTab() {
        JPanel panel = new JPanel(new BorderLayout(10, 10));
        panel.setBorder(BorderFactory.createEmptyBorder(10, 10, 10, 10));

        JPanel bottom = new JPanel(new FlowLayout(FlowLayout.RIGHT));
        JButton btnRefresh = new JButton("Refresh");
        JButton btnResolve = new JButton("Mark as Resolved");
        JButton btnPrint = new JButton("Print Reports");
        bottom.add(btnRefresh);
        bottom.add(btnResolve);
        bottom.add(btnPrint);

        btnRefresh.addActionListener(e -> loadReports());
        btnResolve.addActionListener(e -> resolveSelectedReport());
        btnPrint.addActionListener(e -> printTable(tblReports, "TutorLink PH - User Reports"));

        panel.add(new JScrollPane(tblReports), BorderLayout.CENTER);
        panel.add(bottom, BorderLayout.SOUTH);
        return panel;
    }

    // DATABASE OPERATIONS
    private void refreshAllTables() {
        loadUsers("");
        loadPosts("");
        loadReports();
    }

    private void loadUsers(String keyword) {
        userModel.setRowCount(0);
        String sql = "SELECT id, full_name, email, role, points, badge FROM users WHERE full_name LIKE ? OR email LIKE ?";
        try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement(sql)) {
ps.setString(1, "%" + keyword + "%");
ps.setString(2, "%" + keyword + "%");
ResultSet rs = ps.executeQuery();
while (rs.next()) {
userModel.addRow(new Object[]{
rs.getInt("id"), rs.getString("full_name"), rs.getString("email"),
rs.getString("role"), rs.getInt("points"), rs.getString("badge")
});
}
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Error loading users: " + ex.getMessage());
}
}
private void loadPosts(String keyword) {
postModel.setRowCount(0);
String sql = "SELECT id, tutor_id, headline, subject_focus, grade_level, rate_per_hour, mode, area_location FROM tutoring_posts WHERE subject_focus LIKE ? OR area_location LIKE ?";
try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement(sql)) {
ps.setString(1, "%" + keyword + "%");
ps.setString(2, "%" + keyword + "%");
ResultSet rs = ps.executeQuery();
while (rs.next()) {
postModel.addRow(new Object[]{
rs.getInt("id"), rs.getInt("tutor_id"), rs.getString("headline"),
rs.getString("subject_focus"), rs.getString("grade_level"),
rs.getDouble("rate_per_hour"), rs.getString("mode"), rs.getString("area_location")
});
}
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Error loading posts: " + ex.getMessage());
}
}
private void loadReports() {
reportModel.setRowCount(0);
String sql = "SELECT id, reported_user_id, reporter_user_id, reason, additional_details, status FROM reports";
try (Connection conn = getConnection(); Statement st = conn.createStatement(); ResultSet rs = st.executeQuery(sql)) {
while (rs.next()) {
reportModel.addRow(new Object[]{
rs.getInt("id"), rs.getInt("reported_user_id"), rs.getInt("reporter_user_id"),
rs.getString("reason"), rs.getString("additional_details"), rs.getString("status")
});
}
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Error loading reports: " + ex.getMessage());
}
}
private void addUserDialog() {
JTextField name = new JTextField();
JTextField email = new JTextField();
JTextField pass = new JTextField();
JComboBox role = new JComboBox<>(new String[]{"student", "tutor", "admin"});
Object[] fields = {"Full Name:", name, "Email:", email, "Password:", pass, "Role:", role};
if (JOptionPane.showConfirmDialog(this, fields, "Add New User", JOptionPane.OK_CANCEL_OPTION) == JOptionPane.OK_OPTION) {
if (name.getText().trim().isEmpty() || email.getText().trim().isEmpty() || pass.getText().trim().isEmpty()) {
JOptionPane.showMessageDialog(this, "All fields are required!", "Validation", JOptionPane.WARNING_MESSAGE);
return;
}
String sql = "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)";
try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement(sql)) {
ps.setString(1, name.getText().trim());
ps.setString(2, email.getText().trim());
ps.setString(3, pass.getText().trim());
ps.setString(4, role.getSelectedItem().toString());
ps.executeUpdate();
loadUsers("");
JOptionPane.showMessageDialog(this, "User added successfully!");
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Insert failed: " + ex.getMessage());
}
}
}
private void verifySelectedTutor() {
int row = tblUsers.getSelectedRow();
if (row == -1) { JOptionPane.showMessageDialog(this, "Select a user first."); return; }
int id = (int) userModel.getValueAt(row, 0);
try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement("UPDATE users SET badge = 'Verified Tutor', points = points + 50 WHERE id = ?")) {
ps.setInt(1, id);
ps.executeUpdate();
loadUsers("");
JOptionPane.showMessageDialog(this, "User verified and awarded +50 points!");
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Update failed: " + ex.getMessage());
}
}
private void updatePostRate() {
int row = tblPosts.getSelectedRow();
if (row == -1) { JOptionPane.showMessageDialog(this, "Select a post first."); return; }
int id = (int) postModel.getValueAt(row, 0);
String input = JOptionPane.showInputDialog(this, "Enter new rate per hour:");
if (input != null && !input.trim().isEmpty()) {
try {
double rate = Double.parseDouble(input.trim());
try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement("UPDATE tutoring_posts SET rate_per_hour = ? WHERE id = ?")) {
ps.setDouble(1, rate);
ps.setInt(2, id);
ps.executeUpdate();
loadPosts("");
}
} catch (NumberFormatException nfe) {
JOptionPane.showMessageDialog(this, "Please enter a valid number.");
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Update failed: " + ex.getMessage());
}
}
}
private void resolveSelectedReport() {
int row = tblReports.getSelectedRow();
if (row == -1) { JOptionPane.showMessageDialog(this, "Select a report first."); return; }
int id = (int) reportModel.getValueAt(row, 0);
try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement("UPDATE reports SET status = 'resolved' WHERE id = ?")) {
ps.setInt(1, id);
ps.executeUpdate();
loadReports();
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Error: " + ex.getMessage());
}
}
private void deleteSelectedRow(JTable table, String tableName, Runnable reload) {
int row = table.getSelectedRow();
if (row == -1) { JOptionPane.showMessageDialog(this, "Select a record to delete."); return; }
int id = (int) table.getValueAt(row, 0);
if (JOptionPane.showConfirmDialog(this, "Delete record ID " + id + "?", "Confirm Delete", JOptionPane.YES_NO_OPTION) == JOptionPane.YES_OPTION) {
try (Connection conn = getConnection(); PreparedStatement ps = conn.prepareStatement("DELETE FROM " + tableName + " WHERE id = ?")) {
ps.setInt(1, id);
ps.executeUpdate();
reload.run();
} catch (SQLException ex) {
JOptionPane.showMessageDialog(this, "Delete failed: " + ex.getMessage());
}
}
}
private void printTable(JTable table, String headerText) {
try {
table.print(JTable.PrintMode.FIT_WIDTH, new java.text.MessageFormat(headerText), null);
} catch (Exception ex) {
JOptionPane.showMessageDialog(this, "Print error: " + ex.getMessage());
}
}
public static void main(String[] args) {
SwingUtilities.invokeLater(() -> new TutorLinkAdminApp().setVisible(true));
}
}