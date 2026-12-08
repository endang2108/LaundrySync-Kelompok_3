package com.laundrysync.client.view;
import java.awt.*;
import javax.swing.*;
import javax.swing.border.EmptyBorder;
import javax.swing.plaf.basic.BasicButtonUI;
import javax.swing.table.*;
public final class Theme {
    public static final Color NAVY=new Color(24,49,83), BLUE=new Color(39,101,220), BG=new Color(242,245,250), TEXT=new Color(35,48,66);
    private Theme(){}
    public static JButton button(String text,Color color){
        JButton b=new JButton(text);
        b.setUI(new BasicButtonUI());   // paksa tampilan polos agar warna tidak diabaikan Windows
        b.setOpaque(true);b.setContentAreaFilled(true);b.setBorderPainted(false);
        b.setBackground(color);b.setForeground(Color.WHITE);b.setFocusPainted(false);
        b.setFont(new Font("SansSerif",Font.BOLD,13));b.setBorder(new EmptyBorder(11,18,11,18));
        b.setCursor(Cursor.getPredefinedCursor(Cursor.HAND_CURSOR));return b;
    }
    public static void styleTable(JTable t){
        t.setRowHeight(34);t.setFont(new Font("SansSerif",Font.PLAIN,13));t.setGridColor(new Color(210,216,224));
        t.setSelectionBackground(new Color(213,229,255));t.setSelectionForeground(TEXT);
        JTableHeader h=t.getTableHeader();
        h.setReorderingAllowed(false);
        h.setDefaultRenderer(new DefaultTableCellRenderer(){
            @Override public Component getTableCellRendererComponent(JTable tb,Object v,boolean sel,boolean foc,int r,int c){
                super.getTableCellRendererComponent(tb,v,false,false,r,c);
                setOpaque(true);setBackground(NAVY);setForeground(Color.WHITE);
                setFont(new Font("SansSerif",Font.BOLD,13));setHorizontalAlignment(SwingConstants.CENTER);
                setBorder(new EmptyBorder(0,8,0,8));return this;
            }
        });
        h.setPreferredSize(new Dimension(0,36));
    }
}